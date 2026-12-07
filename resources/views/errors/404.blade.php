@extends('layouts.app')

@section('content')
    <section class="min-h-[70vh] flex items-center justify-center px-4 sm:px-6 py-20">
        <div class="max-w-lg w-full text-center rounded-3xl border border-outline-variant/50 dark:border-cad-dark-line bg-surface/95 dark:bg-cad-dark-card/95 p-8 sm:p-10 shadow-xl">
            <span class="inline-flex items-center justify-center px-3.5 py-1 rounded-full text-xs font-bold tracking-widest uppercase bg-primary-container/70 text-primary dark:bg-primary/20 dark:text-inverse-primary mb-4">
                {{ __('site.errors.404_badge') }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface dark:text-inverse-on-surface mb-3">
                {{ __('site.errors.404_title') }}
            </h1>
            <p class="text-sm sm:text-base text-on-surface-variant dark:text-outline-variant leading-relaxed mb-7">
                {{ __('site.errors.404_desc') }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('home') }}"
                    class="micro-press inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-secondary transition-colors">
                    {{ __('site.errors.back_home') }}
                </a>
                <a href="{{ route('product') }}"
                    class="micro-press inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line text-sm font-semibold text-on-surface dark:text-inverse-on-surface hover:border-primary hover:text-primary transition-colors">
                    {{ __('site.errors.view_catalog') }}
                </a>
            </div>
        </div>
    </section>
@endsection
