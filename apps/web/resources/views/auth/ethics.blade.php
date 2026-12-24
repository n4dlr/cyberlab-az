@extends('layouts.app')
@section('title', 'Etik Qaydalar (Ethical Rules) — CyberLab AZ')

@section('content')
<div class="max-w-xl mx-auto surface rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-3">Etik Davranış Qaydaları (Ethical Guidelines)</h1>
    <ul class="list-disc pl-5 text-sm text-muted space-y-2 mb-5">
        <li>Platformadakı bütün praktik sınaqlar yalnız izolyasiyalı laboratoriya mühitində (Isolated Lab) aparılır.</li>
        <li>Öyrənilən texnikaların icazəsiz xarici sistemlərə tətbiqi qəti qadağandır və qanunvericiliklə məsuliyyət yaradır.</li>
        <li>Şəxsi zəiflik və ya flag aşkarlandıqda yalnız müəyyən edilmiş etik hesabat qaydasından istifadə edilir.</li>
    </ul>

    <form action="{{ route('ethics.accept') }}" method="POST" class="space-y-4">
        @csrf
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="accept" value="1" required>
            <span>Yuxarıdakı etik qaydaları oxudum və qəbul edirəm.</span>
        </label>
        <button type="submit" class="btn-primary">Qəbul et və davam et</button>
    </form>
</div>
@endsection
