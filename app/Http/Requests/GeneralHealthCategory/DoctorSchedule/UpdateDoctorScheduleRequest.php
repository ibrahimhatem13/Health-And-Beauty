<?php

namespace App\Http\Requests\GeneralHealthCategory\DoctorSchedule;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schedules' => 'required|array|min:1',
            'schedules.*.day_of_week' => 'required|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
            'schedules.*.start_time' => 'required|date_format:H:i',
            'schedules.*.end_time' => 'required|date_format:H:i|after:schedules.*.start_time',
            'schedules.*.is_available' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'schedules.*.end_time.after' => 'وقت الانتهاء يجب أن يكون بعد وقت البداية',
        ];
    }
}
