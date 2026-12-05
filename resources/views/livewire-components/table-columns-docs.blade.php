<x-layouts::app title="Table · Columns">
    <x-docs-page :navigation="['Columns' => ['table-demo' => 'Demo', 'table-usage' => 'Usage', 'table-parameters' => 'Parameters', 'cell-values' => 'Cell values', 'row-number-column' => 'RowNumberColumn', 'column-styling' => 'Column styling', 'sorting' => 'Sorting']]">
        <article class="mx-auto flex min-w-0 max-w-4xl flex-col gap-8">
            <header class="space-y-2">
                <p class="text-sm text-slate-500 dark:text-slate-400">TABLE</p>
                <h1 class="text-3xl font-semibold">Columns</h1>
                <p>Manage table's columns.</p>
            </header>
            <section id="table-demo" class="space-y-4">
                <h2 class="text-xl font-medium">Demo</h2>
                <div data-demo-mode="livewire">
                    @include('livewire-components.demos.table-columns')
                </div>
            </section>
            <section id="table-usage" class="space-y-4">
                <h2 class="text-xl font-medium">Usage</h2>
                @include('livewire-components.examples.table-columns')
            </section>
            <section id="table-parameters">
                @include('livewire-components.attributes.table-columns')
            </section>
            <section id="cell-values" class="space-y-3">
                <h2 class="text-xl font-medium">Cell values</h2>
                <p>Table reads the displayed value from the column's <x-sirius::code>key</x-sirius::code>. Use <x-sirius::code>field</x-sirius::code> when its search/sort path differs. Only columns marked <x-sirius::code>searchable</x-sirius::code> participate in global search.</p>
                <p>Use a formatter for text such as prices or dates. Its second argument is the original record, so the demo appends Paid to settled amounts. Formatting does not change search or sorting.</p>
                <p>Use a cell view for markup such as the status badge. It receives <x-sirius::code>$record</x-sirius::code> and <x-sirius::code>$column</x-sirius::code>. A view takes precedence over a formatter; ordinary cell values and formatter strings are escaped.</p>
            </section>
            <section id="row-number-column" class="space-y-3">
                <h2 class="text-xl font-medium">RowNumberColumn</h2>
                <p>Import <x-sirius::code>Sirius\Ui\Table\RowNumberColumn</x-sirius::code> and place <x-sirius::code>new RowNumberColumn()</x-sirius::code> where you want row numbers in <x-sirius::code>columns()</x-sirius::code>. It works with both Eloquent and Collection sources.</p>
                <p>Each number is the row's position in the current results. With 10 rows per page, page two starts at 11. Searching, filtering, or sorting another column updates the numbers to follow the displayed order.</p>
                <p>The default heading is <x-sirius::code>#</x-sirius::code>. For a custom heading and width, use <x-sirius::code>new RowNumberColumn(label: 'No.', width: '4rem')</x-sirius::code>. The <x-sirius::code>class</x-sirius::code> and <x-sirius::code>style</x-sirius::code> options apply to the header and each numbered cell.</p>
            </section>
            <section id="column-styling" class="space-y-3">
                <h2 class="text-xl font-medium">Column styling</h2>
                <p>The demo sets Invoice to <x-sirius::code>8rem</x-sirius::code> and Customer to <x-sirius::code>14rem</x-sirius::code>. The remaining columns fill the available space; narrow containers scroll horizontally.</p>
                <p>Classes and inline styles apply to both the header and data cells, including cells rendered with a view. The Amount column uses tabular numbers and the primary color.</p>
            </section>
            <section id="sorting" class="space-y-3">
                <h2 class="text-xl font-medium">Sorting</h2>
                <p>Click a sortable heading to cycle ascending, descending, and unsorted. Shift-click to add or change another sorted column; numbers show priority. A plain click keeps only that column.</p>
                <p>Table accepts only registered sortable keys. Removing all sorting restores the source's initial order. Sorted rows use the record key as a tie-breaker.</p>
            </section>
        </article>
    </x-docs-page>
</x-layouts::app>
