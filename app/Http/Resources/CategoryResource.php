<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
//الغيت لوكال هي الدالة يلي حطيناها بالمدل وير وبترجع ترو اذا عربي وفولس اذا انجليزي
    $isAr = app()->getLocale() === 'ar';
//حطينا بشكل افنراضي قبل ما نتحقق الاسم الانجليزي  
        $name = $this->name;
        //وبعدها تحقق اذا اللغة عربية واذا الاسم العربي موجود رح يرجع الاسم العربي بدل الانجليزي
        if ($isAr && !empty($this->name_ar)) {
            $name = $this->name_ar;
        }

        $description = $this->description;
        if ($isAr && !empty($this->description_ar)) {
            $description = $this->description_ar;
        }

        return [
            'id'             => $this->id,
            'name'           => $name,
            'name_ar'        => $this->name_ar,
            'description'    => $description,
            'description_ar' => $this->description_ar,
        ];
    }
}