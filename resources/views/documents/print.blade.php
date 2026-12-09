@php
    use App\Models\Document;
    use App\Support\Money;

    $label = Document::TYPES[$document->type]['label'];
    $percent = fn (int $rate): string => rtrim(rtrim(Money::toDecimal($rate), '0'), '.').'%';
    $quantity = fn (int $value): string => rtrim(rtrim(Money::toDecimal($value), '0'), '.');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $label }} {{ $document->number }}</title>
    @vite('resources/css/app.css')
    <style>
        @page { size: A4; margin: 14mm; }

        @media print {
            body { background: #fff !important; }
            .sheet { box-shadow: none !important; margin: 0 !important; max-width: none !important; padding: 0 !important; }
            .screen-only { display: none !important; }
            thead { display: table-header-group; }
            tr, .keep-together { break-inside: avoid; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-outer text-ink">
    <div class="screen-only mx-auto flex max-w-[210mm] items-center justify-between gap-3 px-4 pt-4 text-xs">
        <span>Use your browser's print dialog and choose "Save as PDF" to make a PDF.</span>
        <button type="button" class="rounded-xl bg-dark px-4 py-2 font-semibold text-white" onclick="window.print()">Print</button>
    </div>
    @if (! isset($company['name']))
        <p class="screen-only mx-auto mt-3 max-w-[210mm] rounded-xl bg-accent-soft px-4 py-3 text-xs text-accent-text">
            Your company details are not set. Add the ORBIT_COMPANY_* values to the .env file before sending this document.
        </p>
    @endif

    <main class="sheet mx-auto my-4 max-w-[210mm] bg-white p-10 text-xs shadow-lg">
        <header class="flex justify-between gap-6 border-b-2 border-dark pb-5">
            <div>
                @isset($company['name'])
                    <div class="text-base font-semibold" dir="auto">{{ $company['name'] }}</div>
                @endisset
                @foreach (['address', 'email', 'phone'] as $key)
                    @isset($company[$key])
                        <div class="text-slate-600" dir="auto">{{ $company[$key] }}</div>
                    @endisset
                @endforeach
                @isset($company['tax_number'])
                    <div class="text-slate-600">Tax number: {{ $company['tax_number'] }}</div>
                @endisset
            </div>
            <div class="text-right">
                <h1 class="text-2xl font-semibold tracking-wide text-dark uppercase">{{ $label }}</h1>
                <div class="mt-1 font-semibold">{{ $document->number }}</div>
                @if ($document->status === 'Draft' || $document->status === 'Cancelled')
                    <div class="mt-1 text-lg font-bold tracking-widest text-rose-700 uppercase">{{ $document->status }}</div>
                @else
                    <div class="mt-1 text-slate-600">{{ $document->status }}</div>
                @endif
            </div>
        </header>

        <section class="mt-5 flex justify-between gap-6">
            <div>
                <h2 class="font-semibold text-accent-strong uppercase">Client</h2>
                <div class="font-semibold" dir="auto">{{ $client['name'] }}</div>
                @foreach (['contact', 'email', 'phone'] as $key)
                    @if ($client[$key] ?? null)
                        <div class="text-slate-600" dir="auto">{{ $client[$key] }}</div>
                    @endif
                @endforeach
            </div>
            <dl class="grid grid-cols-[auto_auto] gap-x-4 gap-y-1 self-start text-right">
                <dt class="text-slate-500">Issued</dt>
                <dd>{{ $document->issued_on?->format('j M Y') ?? 'Not issued' }}</dd>
                @if ($document->due_on)
                    <dt class="text-slate-500">Due</dt>
                    <dd>{{ $document->due_on->format('j M Y') }}</dd>
                @endif
                <dt class="text-slate-500">Currency</dt>
                <dd>JOD</dd>
            </dl>
        </section>

        <table class="mt-6 w-full border-collapse text-left">
            <thead>
                <tr class="bg-dark text-white">
                    <th class="p-2">Description</th>
                    <th class="p-2 text-right">Qty</th>
                    <th class="p-2 text-right">Rate</th>
                    <th class="p-2 text-right">Amount</th>
                    <th class="p-2">Tax</th>
                    <th class="p-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($totals['lines'] as $line)
                    <tr class="border-b border-line align-top">
                        <td class="p-2" dir="auto">{{ $line['description'] }}</td>
                        <td class="p-2 text-right">{{ $quantity($line['quantity']) }}</td>
                        <td class="p-2 text-right">{{ Money::format($line['rate_fils']) }}</td>
                        <td class="p-2 text-right">{{ Money::format($line['amount_fils']) }}</td>
                        <td class="p-2">
                            @forelse ($line['taxes'] as $index => $tax)
                                <div>
                                    <span dir="auto">{{ $tax['name'] }}</span> {{ $percent($tax['rate']) }}{{ $tax['compound'] ? ' (compound)' : '' }}:
                                    {{ Money::format($line['tax_amounts'][$index]) }}
                                </div>
                            @empty
                                <span class="text-slate-500">None</span>
                            @endforelse
                        </td>
                        <td class="p-2 text-right font-semibold">{{ Money::format($line['total_fils']) }}</td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="6">No lines yet.</td></tr>
                @endforelse
            </tbody>
        </table>

        <dl class="keep-together mt-4 ml-auto grid w-64 grid-cols-2 gap-y-1 text-right">
            <dt class="text-slate-500">Subtotal</dt>
            <dd>{{ Money::format($totals['subtotal_fils']) }}</dd>
            <dt class="text-slate-500">Tax</dt>
            <dd>{{ Money::format($totals['tax_fils']) }}</dd>
            <dt class="border-t-2 border-dark pt-1 text-sm font-semibold">Total JOD</dt>
            <dd class="border-t-2 border-dark pt-1 text-sm font-semibold">{{ Money::format($totals['total_fils']) }}</dd>
        </dl>

        @if ($document->terms)
            <section class="keep-together mt-6">
                <h2 class="font-semibold text-accent-strong uppercase">Terms</h2>
                <p class="whitespace-pre-line" dir="auto">{{ $document->terms }}</p>
            </section>
        @endif
    </main>
</body>
</html>
