<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Book;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\UpdatePaymentStatusRequest;


class OrderController extends Controller
{
    use ApiResponse;

    public function store(StoreOrderRequest $request)
    {
        // جلب البيانات التي نجحت في التحقق فقط
        $validated = $request->validated();

        // المرحلة 1: فحص توفر الكمية لكل كتاب قبل إنشاء الطلب (بدون خصم الآن)
        foreach ($validated['items'] as $item) {
            $book = Book::find($item['book_id']);

            // إذا بعت الفرونت كمية نأخذها، وإذا لم يبعث نعتبرها 1
            if (isset($item['quantity'])) {
                $quantity = $item['quantity'];
            } else {
                $quantity = 1;
            }

            // إذا كانت الكمية المتوفرة في المكتبة أقل من المطلوبة نرفض الطلب
            if ($book->quantity < $quantity) {
                return $this->error(
                    'BOOK_NOT_AVAILABLE',
                    'The requested quantity for book (' . $book->title . ') is not available.',
                    409
                );
            }
        }

        // تجهيز الملاحظات: إذا موجودة نأخذها، وإلا نضعها null
        if (isset($validated['notes'])) {
            $notes = $validated['notes'];
        } else {
            $notes = null;
        }

        // المرحلة 2: حفظ الطلب الأساسي والكتب التابعة له داخل Transaction
        $order = DB::transaction(function () use ($request, $validated, $notes) {

            // إنشاء سطر جديد في جدول orders
            $order = Order::create([
                'user_id'           => $request->user()->id,
                'status'            => 'preparing',
                'payment_status'    => 'unpaid',
                'payment_method'    => $validated['payment_method'],
                'transaction_number' => $validated['payment_method'] === 'shamcash' ? $validated['transaction_number'] : null,
                'delivery_location' => $validated['delivery_location'],
                'notes'             => $notes,
            ]);

            // إضافة كل كتاب مطلوب كسطر جديد في جدول order_items
            foreach ($validated['items'] as $item) {
                $book = Book::find($item['book_id']);

                if (isset($item['quantity'])) {
                    $quantity = $item['quantity'];
                } else {
                    $quantity = 1;
                }

                $order->items()->create([
                    'book_id'     => $book->id,
                    'quantity'    => $quantity,
                    'unit_price'  => $book->price,
                    'return_date' => $item['return_date'],
                ]);
            }

            return $order;
        });

        // المرحلة 3: تحميل علاقة الكتب لعرضها في الـ Resource ثم إرجاع الرد
        $order->load('items.book');

        return $this->success(new OrderResource($order), 201);
    }



        // عرض  الطلبات 
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'owner') {
            // صاحب المكتبة: جلب كل الطلبات مع بيانات صاحب الطلب والكتب (الأحدث أولاً)
            $orders = Order::with(['user', 'items.book'])
                ->latest()
                ->get();
        } else {
            // المستعير: جلب طلباته فقط مع الكتب (الأحدث أولاً)
            $orders = $user->orders()
                ->with('items.book')
                ->latest()
                ->get();
        }

        return $this->success(OrderResource::collection($orders), 200);
    }

    // عرض تفاصيل طلب واحد حسب رقمه
    public function show(Request $request, $id)
    {
        $user = $request->user();

        // البحث عن الطلب في قاعدة البيانات
        $order = Order::find($id);

        // إذا لم يوجد طلب بهذا الرقم نرجع 404
        if (!$order) {
            return $this->error('NOT_FOUND', 'Order not found.', 404);
        }

        // منع المستعير من مشاهدة طلب شخص آخر (صاحب المكتبة مسموح له مشاهدة الكل)
        if ($user->role !== 'owner' && $order->user_id != $user->id) {
            return $this->error('FORBIDDEN', 'You are not allowed to view this order.', 403);
        }

        // تحميل العلاقات المناسبة حسب دور المستخدم
        if ($user->role === 'owner') {
            $order->load(['user', 'items.book']);
        } else {
            $order->load('items.book');
        }

        return $this->success(new OrderResource($order), 200);
    }

    
    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        // جلب الطلب مع قائمة كتبه (items) لأننا سنحتاجها عند الشحن
        $order = Order::with('items')->find($id);

        // إذا لم يوجد طلب بهذا الرقم نوقف التنفيذ ونرجع 404
        if (!$order) {
            return $this->error('NOT_FOUND', 'Order not found.', 404);
        }

        // سحب الحالة الجديدة بعد نجاح التحقق في UpdateOrderStatusRequest
        $newStatus = $request->validated()['status'];

        //  السماح بالتسلسل الإجباري فقط: preparing -> shipped -> received 
        // (يمنع القفز أو الرجوع للخلف حتى لا يُخصم المخزون مرتين)
        //ومتغير يحزن قيمة بوليانة ترو في حال هي الشرط بتحقق التسلسل الاجباري
        $isValidTransition =
            ($order->status === 'preparing' && $newStatus === 'shipped') ||
            ($order->status === 'shipped' && $newStatus === 'received');

        if (!$isValidTransition) {
            return $this->error('INVALID_STATUS_TRANSITION', 'Invalid order status transition.', 409);
        }

        // اذا كان الهدف نحول لتم الارسال بدنا ننقص من الكمية
        if ($newStatus === 'shipped') {
            // فتح معاملة مؤقتة (مسودة): لا يُثبّت أي تعديل إلا عند commit
            DB::beginTransaction();

            try {
                // المرور على كل كتاب داخل الطلب للتحقق من توفره وخصم كميته
                foreach ($order->items as $item) {
                    // قفل سطر الكتاب مؤقتاً في قاعدة البيانات لمنع تضارب طلبين في نفس اللحظة
                    $book = Book::lockForUpdate()->find($item->book_id);

                    // إذا حُذف الكتاب أو كميته أقل من المطلوب: نلغي كل الخصومات السابقة ونرجع 409
                    if (!$book || $book->quantity < $item->quantity) {
                        DB::rollBack();
                        return $this->error('BOOK_NOT_AVAILABLE', 'Not enough stock for one of the books.', 409);
                    }

                    //  خصم الكمية المطلوبة من مخزون الكتاب وحفظها ضمن المعاملة المؤقتة اذا نفد من الشرط يلي قبل
                    $book->quantity = $book->quantity - $item->quantity;
                    $book->save();
                }

                // تحديث حالة الطلب إلى shipped بعد التأكد من خصم كل الكتب بنجاح
                $order->update(['status' => 'shipped']);

                // تثبيت كل التغييرات نهائياً في قاعدة البيانات وفك القفل عن الكتب
                DB::commit();
            } catch (\Throwable $e) {
                // شبكة أمان: لو حدث أي خطأ تقني مفاجئ نلغي المعاملة ونعيد رمي الخطأ للارافيل
                DB::rollBack();
                throw $e;
            }
        } else {
            // في حال كان الهدف هو تحويل الطلب إلى received (استلام المستعير للكتب) فقط نحدث حالة الطلب دون خصم أي كمية
            $order->update(['status' => $newStatus]);
        }

        // تحميل بيانات صاحب الطلب والكتب بعد نجاح التحديث لعرضها في الرد
        $order->load(['user', 'items.book']);

        return $this->success(new OrderResource($order), 200);
    }

    // تحديث حالة الدفع بين unpaid و paid (مستقلة عن حالة الطلب، لصاحب المكتبة فقط)
    public function updatePaymentStatus(UpdatePaymentStatusRequest $request, $id)
    {
        // البحث عن الطلب برقمه فقط (لا نحتاج items هنا لأنه لا يوجد خصم مخزون)
        $order = Order::find($id);

        if (!$order) {
            return $this->error('NOT_FOUND', 'Order not found.', 404);
        }

        // تحديث عمود حالة الدفع فقط وترك باقي الحقول (مثل transaction_number) كما هي
        $order->update([
            'payment_status' => $request->validated()['payment_status'],
        ]);

        // تحميل العلاقات وإرجاع الطلب المحدّث لصاحب المكتبة
        $order->load(['user', 'items.book']);

        return $this->success(new OrderResource($order), 200);
    }


    

}
