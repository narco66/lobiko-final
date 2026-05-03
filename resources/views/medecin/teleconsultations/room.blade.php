@extends('layouts.dashboard')
@section('title', 'Salle de téléconsultation')
@section('page-title', '')
@section('content')
<div class="flex flex-col h-full" style="height: calc(100vh - 64px);">
    {{-- Top bar --}}
    <div class="flex items-center justify-between gap-4 px-4 py-2 bg-gray-900 text-white shrink-0">
        <div class="flex items-center gap-3">
            <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
            <span class="text-sm font-medium">En direct — {{ $teleconsultation->patient->full_name }}</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-400" id="elapsed-time">00:00</span>
            <form method="POST" action="{{ route('medecin.teleconsultations.update', $teleconsultation) }}" id="end-form">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="completed">
                <button type="submit"
                        onclick="return confirm('Terminer la téléconsultation ?')"
                        class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs font-medium hover:bg-red-700">
                    Terminer
                </button>
            </form>
            <a href="{{ route('medecin.teleconsultations.show', $teleconsultation) }}"
               class="px-3 py-1.5 bg-gray-700 text-gray-200 rounded-lg text-xs hover:bg-gray-600">
                ← Retour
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
            enableNoisyMicDetection: true,
        },
        interfaceConfigOverwrite: {
            TOOLBAR_BUTTONS: ['microphone','camera','closedcaptions','desktop','fullscreen','fodeviceselection','hangup','chat','recording','sharedvideo','settings','raisehand','videoquality','filmstrip','stats','shortcuts'],
            SHOW_JITSI_WATERMARK: false,
            DEFAULT_BACKGROUND: '#1a1a2e',
        },
    };

    const api = new JitsiMeetExternalAPI(domain, options);

    // Elapsed timer
    const startTime = Date.now();
    setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        const mm = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const ss = String(elapsed % 60).padStart(2, '0');
        document.getElementById('elapsed-time').textContent = mm + ':' + ss;
    }, 1000);

    // Auto-end on hangup
    api.addEventListener('readyToClose', () => {
        document.getElementById('end-form').submit();
    });
})();
</script>
@endsection
