@if(session('error'))
    <div class="alert alert-warning">
        {{ session('error') }}
    </div>
@endif

<form method="POST" action="{{ route('profile.requestDelete') }}">
    <div class="alert alert-warning" role="alert">
        بحذف حسابك تحذف جميع حجوزاتك ان وجدت و تصبح المواعيد المحجوزة متاحة مجددا لجميع الأساتذة.
    </div>
    @csrf
    <div class="mb-3">
        <label for="message" class="form-label">لماذا تريد حذف حسابك?</label>
        <select name="message" class="form-select" id="">
            <option value="تمت نقلتي من المعهد/أنوي الانتقال الى معهد آخر">تمت نقلتي من المعهد/أنوي الانتقال الى معهد آخر</option>
            <option value="طريقة استعمال التطبيقة معقد نسبيا.">طريقة استعمال التطبيقة معقد نسبيا.</option>
            <option value="أسباب أخرى">أسباب أخرى</option>
        </select>
    </div>
    @php
    $hasPendingRequest = auth()->user()
        ->deletionRequests()
        ->where('status', 'pending')
        ->exists();
@endphp

<button class="btn btn-danger"
        {{ $hasPendingRequest ? 'disabled' : '' }}>
    طلب حذف الحساب
</button>

@if($hasPendingRequest)
    <p class="text-muted mt-2">
        لديك طلب حذف قيد المعالجة
    </p>
@endif

</form>
