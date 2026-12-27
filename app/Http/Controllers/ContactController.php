<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name'    => ['required', 'string', 'max:255'],
                'email'   => ['required', 'string', 'email', 'max:255'],
                'message' => ['required', 'string', 'max:2000'],
            ],
            [
                'required' => ':attributeは必須です。',
                'email'    => ':attributeは正しいメールアドレス形式で入力してください。',
                'max'      => ':attributeは:max文字以内で入力してください。',
            ],
            [
                'name'    => '名前',
                'email'   => 'メールアドレス',
                'message' => 'お問い合わせ内容',
            ]
        );

        Mail::raw(
            "名前: {$validated['name']}\nメールアドレス: {$validated['email']}\n\n{$validated['message']}",
            function ($mail_message) use ($validated) {
                $mail_message->to(config('mail.from.address'))
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('お問い合わせ');
            }
        );

        return redirect()
            ->route('index')
            ->with('status', 'お問い合わせを送信しました。');
    }
}
