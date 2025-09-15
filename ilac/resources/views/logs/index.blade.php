@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm" style="background-color: #2f2f2f; color: white; border-radius: 15px;">
                    <div class="card-header bg-dark text-white" style="border-radius: 15px 15px 0 0;">
                        <h4 class="mb-0">📜 Sistem Logları</h4>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($logs->isEmpty())
                            <p class="text-center py-4">Henüz bir log kaydı bulunmamaktadır.</p>
                        @else
                            <ul class="list-group list-group-flush">
                                @foreach($logs as $log)
                                    <li class="list-group-item" style="background-color: #3a3a3a; color: white; border-color: #4a4a4a;">
                                        <span class="fw-bold">[{{ $log->created_at->format('d.m.Y H:i:s') }}]</span> - {{ $log->message }}
                                    </li>
                                @endforeach
                            </ul>
                            <div class="mt-4 d-flex justify-content-center">
                                {{ $logs->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Sayfalama linkleri için karanlık tema uyumluluğu */
        .pagination .page-link {
            background-color: #4a4a4a;
            border-color: #5a5a5a;
            color: #f0f0f0;
        }
        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }
        .pagination .page-item.disabled .page-link {
            background-color: #3a3a3a;
            border-color: #4a4a4a;
            color: #6c757d;
        }
        .pagination .page-link:hover {
            background-color: #5a5a5a;
            color: #ffffff;
        }
    </style>
@endpush
