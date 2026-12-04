<x-sirius::button data-sir-dialog-open="toast-demo-dialog">Toast from Dialog</x-sirius::button>

<x-sirius::dialog id="toast-demo-dialog" header="Project update" initial-focus="#toast-dialog-notify">
    <p>Show a Toast while this Dialog stays open.</p>
    <x-slot:footer>
        <x-sirius::button id="toast-dialog-notify" variant="primary" data-sir-toast-open="dialog-notification">Show notification</x-sirius::button>
        <x-sirius::button variant="ghost" data-sir-dialog-close>Close Dialog</x-sirius::button>
    </x-slot:footer>
</x-sirius::dialog>

<x-sirius::toast id="dialog-notification" title="Dialog notification" text="This notification was triggered from the Dialog." variant="success" icon="heroicon-o-check-circle" :duration="0" />
