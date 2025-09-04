@extends('layouts.master-auth')
@section('content')
    <style>
        :root {
            --bg: #f0f5fc;
            --card: #ffffff;
            --radius: 20px;
            --shadow-light: rgba(255, 255, 255, 0.7);
            --shadow-dark: rgba(0, 0, 0, 0.08);
            --accent: #7c3aed;
            /* بنفسجي غني */
            --accent-light: #c3b5ff;
            --text: #1f2d3a;
            --muted: #6e7a93;
            --transition: .35s cubic-bezier(.4, .2, .2, 1);
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #eef7fe 0%, #f0f5fc 60%);
        }

        .confirmation-section {
            min-height: 100vh;
            padding: 2rem 1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--bg);
        }

        .confirmation-container {
            position: relative;
            background: var(--card);
            max-width: 520px;
            width: 100%;
            padding: 3rem 2.5rem 2.5rem;
            border-radius: var(--radius);
            box-shadow:
                0 30px 60px -10px var(--shadow-dark),
                inset 0 0 10px rgba(124, 58, 237, 0.05);
            display: flex;
            flex-direction: column;
            gap: 1rem;
            overflow: hidden;
            transition: var(--transition);
        }

        .confirmation-container:hover {
            transform: translateY(-2px);
        }

        .confirmation-icon {
            margin: 0 auto;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(124, 58, 237, .9) 0%, rgba(147, 119, 255, .8) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 25px 50px -5px rgba(124, 58, 237, 0.5);
            animation: pop 1.2s ease-out forwards;
        }

        .confirmation-icon .icon-inner {
            width: 64px;
            height: 64px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 15px 40px rgba(124, 58, 237, 0.2);
            transform: scale(0.95);
            animation: bounce 1.5s infinite alternate;
        }

        .confirmation-icon i {
            font-size: 28px;
            color: var(--accent);
        }

        .btn-home {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1.8rem;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            color: white;
            border-radius: 999px;
            overflow: hidden;
            cursor: pointer;
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 60%);
            box-shadow: 0 20px 50px -5px rgba(99, 102, 241, 0.6);
            transition: transform .3s cubic-bezier(.4, .2, .2, 1), filter .3s;
        }

        .btn-home .btn-content {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 2;
        }

        .btn-home i {
            display: inline-block;
            font-size: 1rem;
            transition: transform .3s;
        }

        .btn-home .btn-bg {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.25), transparent 60%);
            filter: blur(15px);
            opacity: 0.6;
            pointer-events: none;
            transition: opacity .3s;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        .btn-home:hover i {
            transform: translateX(2px) scale(1.05);
        }

        .btn-home:active {
            transform: translateY(1px);
            box-shadow: 0 12px 30px -5px rgba(99, 102, 241, 0.7);
        }

        @media (max-width: 600px) {
            .btn-home {
                padding: 0.7rem 1.4rem;
                font-size: 0.9rem;
            }
        }

        @keyframes pop {
            0% {
                transform: scale(0.6);
                opacity: 0;
            }

            70% {
                transform: scale(1.05);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes bounce {
            to {
                transform: scale(1);
            }
        }

        .confirmation-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            letter-spacing: 0.5px;
        }

        .confirmation-message {
            font-size: 1rem;
            color: var(--text);
            line-height: 1.6;
        }

        .confirmation-message p {
            margin: .75rem 0;
        }

        .inline-form {
            display: inline;
        }

        .link-button {
            background: none;
            border: none;
            padding: 0;
            font-weight: 600;
            color: var(--accent);
            cursor: pointer;
            text-decoration: underline;
            position: relative;
            transition: var(--transition);
        }

        .link-button:hover {
            filter: brightness(1.1);
        }

        .actions {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .9rem 1.8rem;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            background: var(--accent);
            color: #fff;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            box-shadow: 0 20px 50px -10px rgba(124, 58, 237, 0.5);
        }

        .btn i {
            font-size: 14px;
        }

        .btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        .note {
            margin-top: .5rem;
            font-size: .75rem;
            color: var(--muted);
            text-align: center;
        }

        /* subtle gradient underline for email */
        .confirmation-message strong {
            position: relative;
        }

        .confirmation-message strong::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -3px;
            width: 100%;
            height: 4px;
            border-radius: 3px;
            background: linear-gradient(90deg, rgba(124, 58, 237, .4), rgba(147, 119, 255, .4));
        }

        /* flash placeholder if you want */
        .flash {
            padding: .75rem 1rem;
            border-radius: 10px;
            font-size: .85rem;
            margin-top: .5rem;
            display: inline-block;
            backdrop-filter: blur(6px);
        }

        .flash.success {
            background: rgba(16, 185, 129, 0.1);
            color: #065f46;
            border: 1px solid rgba(16, 185, 129, 0.4);
        }

        .flash.error {
            background: rgba(244, 63, 94, 0.1);
            color: #9f1239;
            border: 1px solid rgba(244, 63, 94, 0.4);
        }

        /* responsive */
        @media (max-width: 720px) {
            .confirmation-container {
                padding: 2.5rem 1.8rem;
            }

            .confirmation-header h1 {
                font-size: 1.7rem;
            }
        }
    </style>
    <section class="confirmation-section">
        <div class="confirmation-container">
            <div class="confirmation-icon">
                <i class="fas fa-paper-plane"></i>
            </div>
            {{-- عرض رسالة النجاح لو رجعنا بـ status --}}
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    تمّ إرسال رابط التحقق مرة أخرى!
                </div>
            @endif

            <div class="confirmation-header">
                <h1>تم إرسال رابط التحقق</h1>
            </div>

            <div class="confirmation-message">
                <p>لقد أرسلنا رابط تحقق إلى بريدك الإلكتروني <strong>example@email.com</strong>. يرجى التحقق من صندوق الوارد
                    الخاص بك.</p>
                <p>إذا لم تجد البريد الإلكتروني، يرجى التحقق من مجلد الرسائل غير المرغوب فيها (Spam) أو إعادة إرسال الرابط.
                </p>
            </div>

            <button class="btn-home">
                <i class="fas fa-home"></i> العودة إلى الصفحة الرئيسية
            </button>
            </form>

            {{-- الزر أو الرابط المستخدم لإعادة الإرسال --}}
            <form method="POST" action="{{ route($guard . '.verification.resend') }}">
                @csrf
                <button class="resend-link">
                    لم تصلك الرسالة؟ <a href="#">إعادة إرسال رابط التحقق</a>
                </button>

            </form>

        </div>
    </section>
@stop
