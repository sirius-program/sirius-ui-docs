<x-sirius::button data-sir-dialog-open="toast-demo-alert">Toast from Alert</x-sirius::button>

<x-sirius::alert id="toast-demo-alert" title="Project update" text="Show a Toast while this Alert stays open." icon="heroicon-o-information-circle" initial-focus="#toast-alert-notify">
    <x-slot:footer>
        <x-sirius::button id="toast-alert-notify" variant="primary" data-sir-toast-open="alert-notification">Show notification</x-sirius::button>
        <x-sirius::button variant="ghost" data-sir-dialog-close>Close Alert</x-sirius::button>
    </x-slot:footer>
</x-sirius::alert>

<x-sirius::toast id="alert-notification" title="Alert notification" text="This notification was triggered from the Alert." variant="success" icon="heroicon-o-check-circle" :duration="0" />
