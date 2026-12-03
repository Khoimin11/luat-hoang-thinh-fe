<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{9,15}$/'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'service' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'required' => ':attribute là bắt buộc.',
            'string' => ':attribute phải là chuỗi ký tự.',
            'email.email' => 'Email không đúng định dạng.',
            'phone.regex' => 'Số điện thoại phải gồm 9–15 chữ số, có thể bắt đầu bằng dấu +.',
            'min' => ':attribute phải có ít nhất :min ký tự.',
            'max' => ':attribute không được vượt quá :max ký tự.',
        ], [
            'name' => 'Họ và tên',
            'phone' => 'Số điện thoại',
            'email' => 'Email',
            'service' => 'Dịch vụ cần tư vấn',
            'message' => 'Lời nhắn',
        ]);

        $consultation = Consultation::create($validated);

        return response()->json([
            'message' => 'Gửi lời nhắn thành công.',
            'data' => [
                'id' => $consultation->id,
            ],
        ], 201);
    }
}
