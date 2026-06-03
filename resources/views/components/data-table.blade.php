@props([
    'headers' => [],
    'headerClass' => 'table-dark',
])

<div class="table-responsive">
    <table class="table table-bordered table-hover table-sm align-middle text-center">
        <thead class="{{ $headerClass }}">
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
