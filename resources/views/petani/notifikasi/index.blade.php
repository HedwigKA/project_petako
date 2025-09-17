@extends('layouts.app')

@section('content')
    <h2>Notifikasi</h2>
    <ul>
        @foreach ($notifikasis as $notif)
            <li style="margin-bottom:10px;">
                {{ $notif->pesan }}
                @if (!$notif->dibaca)
                    <form method="POST" action="{{ route('notifikasi.baca', $notif->id) }}" style="display:inline;">
                        @csrf
                        <button type="submit">Tandai Dibaca</button>
                    </form>
                @else
                    <span style="color: gray;">(dibaca)</span>
                @endif
            </li>
        @endforeach
    </ul>
@endsection
