@extends('layouts.dashboard')
@section('title', 'Salle de téléconsultation')
@section('page-title', '')
@section('content')
<div class="flex flex-col" style="height: calc(100vh - 64px);">
    {{-- Top bar --}}
    <div class="flex items-center justify-between gap-4 px-4 py-2 bg-gray-900 text-white shrink-0">
        <div class="flex items-center gap-3">
            <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
            <span class="text-sm font-medium">En direct — {{ $teleconsultation->medecin?->full_name }}</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-400" id="elapsed-time">00:00</span>
            <a href="{{ route('patient.teleconsultations.show', $teleconsultation) }}"
               class="px-3 py-1.5 bg-gray-700 text-gray-200 rounded-lg text-xs hover:bg-gray-600">
                ← Quitter
            </a>
        </div>
    </div>

    {{-- Jitsi embed --}}
    <div class="flex-1 relative">
        <div id="jitsi-container" class="absolute inset-0"></div>
    </div>
</div>

<script src="https://meet.jit.si/external_api.js"></script>
<script>
(function () {
    const domain  = 'meet.jit.si';
    const options = {
        roomName: @json($teleconsultation->room_token),
        width:    '100%',
        height:   '100%',
        parentNode: document.getElementById('jitsi-container'),
        userInfo: {
            displayName: @json(auth()->user()->name),
        },
        configOverwrite: {
            startWithAudioMuted: false,
            startWithVideoMuted: false,
        },
        interfaceConfigOverwrite: {
            TOOLBAR_BUTTONS: ['microphone','camera','desktop','fullscreen','hangup','chat','raisehand','videoquality','filmstrip'],
            SHOW_JITSI_WATERMARK: false,
            DEFAULT_BACKGROUND: '#1a1a2e',
        },
    };

    const api = new JitsiMeetExternalAPI(domain, options);

    const startTime = Date.now();
    setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        const mm = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const ss = String(elapsed % 60).padStart(2, '0');
        document.getElementById('elapsed-time').textContent = mm + ':' + ss;
    }, 1000);

    api.addEventListener('readyToClose', () => {
        window.location = @json(route('patient.teleconsultations.show', $teleconsultation));
    });
})();
</script>
@endsection
