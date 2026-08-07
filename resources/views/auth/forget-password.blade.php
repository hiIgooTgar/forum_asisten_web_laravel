@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('content')
<div class="flex flex-col mb-5 sm:mb-6">
    <a href="/" class="left-content-gsap mb-4 sm:mb-6 inline-block w-fit">
        <img src="{{ asset('images/logo/logo-fa.png') }}" class="w-[70px] sm:w-[80px] h-auto" alt="Forum Asisten Logo" onerror="this.style.display='none'">
    </a>

    <h1 class="headline-animate-gsap text-2xl sm:text-3xl font-black text-[#0B0521] tracking-tight leading-tight">
        Reset Password <span class="inline-block bg-gradient-to-r from-[#884BDF] to-[#5b22b0] bg-clip-text text-transparent">Forum Asisten</span>
    </h1>

    <p class="fade-up-gsap text-xs sm:text-sm mt-1.5 text-slate-500 leading-relaxed font-normal">
        Masukkan alamat email Amikom/Universitas yang terdaftar pada akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password akun portal calon asisten Anda.
    </p>
</div>

<form action="{{ route('password.email') }}" method="POST" class="w-full space-y-4">
    @csrf

    <div class="fade-up-gsap flex flex-col w-full">
        <label for="email" class="mb-1 text-xs sm:text-sm font-bold text-[#0B0521]">
            Email <span class="text-rose-500">*</span>
        </label>
        <input type="text" id="email" name="email" value="{{ old('email') }}"
            placeholder="nim@students.amikom.ac.id"
            class="w-full border border-slate-300 py-2.5 sm:py-3 px-3.5 sm:px-4 text-xs sm:text-sm outline-none focus:border-[#884BDF] focus:ring-2 focus:ring-[#884BDF]/20 bg-white text-[#0B0521] rounded-md transition-all placeholder:text-slate-400">
    </div>

    <button type="submit"
        class="left-content-gsap w-full py-3 sm:py-3.5 bg-[#884BDF] hover:bg-[#733cc2] text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2.5 rounded-md transition-all shadow-lg shadow-[#884BDF]/25 active:scale-[0.98] cursor-pointer !mt-5">
        <span>Kirim Tautan Reset Password</span>
        <i class="fa-solid fa-paper-plane text-xs sm:text-sm"></i>
    </button>
</form>

<div class="fade-up-gsap flex items-center justify-center text-xs sm:text-sm mt-6 sm:mt-8 text-slate-500 font-medium">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-slate-600 hover:text-[#884BDF] font-bold transition-colors group">
        <i class="fa-solid fa-arrow-left text-xs sm:text-sm text-slate-500 group-hover:text-[#884BDF] transition-transform group-hover:-translate-x-1"></i>
        <span>Kembali ke Halaman Login</span>
    </a>
</div>
@endsection
