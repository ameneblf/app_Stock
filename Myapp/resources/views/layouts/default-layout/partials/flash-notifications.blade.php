@php
    $flashMessages = collect([
        'success' => session('success'),
        'danger' => session('error'),
        'warning' => session('warning'),
        'info' => session('info'),
    ])->filter();
@endphp

@if($flashMessages->isNotEmpty())
<script>
    $(function () {
        const placementAlign = document.documentElement.dir === 'rtl' ? 'left' : 'right';
        const icons = {
            success: 'fa fa-check-circle',
            danger: 'fa fa-times-circle',
            warning: 'fa fa-exclamation-triangle',
            info: 'fa fa-info-circle'
        };

        @foreach($flashMessages as $type => $message)
            $.notify({
                icon: icons['{{ $type }}'],
                title: @json($type === 'success' ? __('app.saved') : ''),
                message: @json($message)
            }, {
                type: '{{ $type }}',
                allow_dismiss: true,
                newest_on_top: true,
                mouse_over: 'pause',
                showProgressbar: true,
                spacing: 12,
                timer: 500,
                delay: 3500,
                z_index: 10000,
                placement: {
                    from: 'top',
                    align: placementAlign
                },
                offset: {
                    x: 24,
                    y: 78
                },
                animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                },
                template: '<div data-notify="container" class="app-notify alert alert-{0}" role="alert">' +
                    '<button type="button" aria-hidden="true" class="app-notify-close" data-notify="dismiss">&times;</button>' +
                    '<span class="app-notify-icon" data-notify="icon"></span>' +
                    '<div class="app-notify-content">' +
                        '<strong data-notify="title">{1}</strong>' +
                        '<span data-notify="message">{2}</span>' +
                    '</div>' +
                    '<div class="progress" data-notify="progressbar">' +
                        '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
                    '</div>' +
                '</div>'
            });
        @endforeach
    });
</script>
@endif
