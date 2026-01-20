@extends('default')

@section('content')
<div class="container">
    <h1>Cảnh Báo</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row">
        @foreach($canhBao as $cb)
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $cb->Loai }}</h5>
                    <p class="card-text">{{ $cb->Noi_Dung }}</p>
                    <p class="card-text"><small class="text-muted">Mức độ: {{ $cb->Muc_Do }} | {{ $cb->created_at->diffForHumans() }}</small></p>
                    <form action="{{ route('canh-bao.mark-read', $cb->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('POST')
                        <button type="submit" class="btn btn-primary">Đánh dấu đã đọc</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection