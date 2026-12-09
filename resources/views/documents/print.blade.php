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
            .sheet { box-shadow: none !important; margin: 0 !important; max-width: none !important; padding: 0 !important; border-radius: 0 !important; }
            .screen-only { display: none !important; }
            thead { display: table-header-group; }
            tr, .keep-together { break-inside: avoid; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-outer text-ink">
    <div class="screen-only mx-auto mt-4 flex max-w-[210mm] flex-wrap items-center justify-between gap-3 rounded-full bg-white py-2 pr-2 pl-5 text-xs shadow-soft">
        <span class="text-slate-600">Use your browser's print dialog and choose "Save as PDF" to make a PDF.</span>
        <button type="button" class="flex items-center gap-2 rounded-full bg-dark px-5 py-2.5 font-semibold text-white transition-colors hover:bg-accent-strong" onclick="window.print()">
            {{ svg('lucide-printer', 'size-3.5', ['aria-hidden' => 'true']) }} Print
        </button>
    </div>
    @if (! isset($company['name']))
        <p class="screen-only mx-auto mt-3 max-w-[210mm] rounded-2xl bg-accent-soft px-5 py-3 text-xs text-accent-text">
            Your company details are not set. Add the ORBIT_COMPANY_* values to the .env file before sending this document.
        </p>
    @endif

    <main class="sheet mx-auto my-4 max-w-[210mm] rounded-3xl bg-white p-6 text-xs shadow-soft sm:p-10">
        <header class="flex flex-wrap justify-between gap-6 border-b-2 border-accent pb-5">
            <div>
                @isset($company['name'])
                    <div class="text-lg font-extrabold tracking-tight" dir="auto">{{ $company['name'] }}</div>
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
                <h1 class="text-2xl font-extrabold tracking-wide text-accent-strong uppercase">{{ $label }}</h1>
                <div class="mt-1 font-semibold">{{ $document->number }}</div>
                @if ($document->status === 'Draft' || $document->status === 'Cancelled')
                    <div class="mt-1 text-lg font-bold tracking-widest text-rose-700 uppercase">{{ $document->status }}</div>
                @else
                    <div class="mt-1.5 inline-block rounded-full bg-canvas px-3 py-1 font-semibold text-slate-600">{{ $document->status }}</div>
                @endif
            </div>
        </header>

        <section class="mt-5 flex flex-wrap justify-between gap-6">
            <div>
                <h2 class="text-[10px] font-semibold tracking-[0.12em] text-accent-strong uppercase">Client</h2>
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

        <div class="mt-6 overflow-x-auto">
        <table class="w-full min-w-[520px] border-collapse text-left">
            <thead>
                <tr class="bg-canvas text-[10px] tracking-[0.1em] text-slate-600 uppercase">
                    <th class="rounded-l-xl p-2.5">Description</th>
                    <th class="p-2.5 text-right">Qty</th>
                    <th class="p-2.5 text-right">Rate</th>
                    <th class="p-2.5 text-right">Amount</th>
                    <th class="p-2.5">Tax</th>
                    <th class="rounded-r-xl p-2.5 text-right">Total</th>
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
        </div>

        <dl class="keep-together mt-4 ml-auto grid w-64 grid-cols-2 gap-y-1 rounded-2xl bg-canvas p-4 text-right">
            <dt class="text-slate-500">Subtotal</dt>
            <dd>{{ Money::format($totals['subtotal_fils']) }}</dd>
            <dt class="text-slate-500">Tax</dt>
            <dd>{{ Money::format($totals['tax_fils']) }}</dd>
            <dt class="border-t-2 border-accent pt-2 text-sm font-extrabold">Total JOD</dt>
            <dd class="border-t-2 border-accent pt-2 text-sm font-extrabold">{{ Money::format($totals['total_fils']) }}</dd>
        </dl>

        @if ($document->terms)
            <section class="keep-together mt-6">
                <h2 class="text-[10px] font-semibold tracking-[0.12em] text-accent-strong uppercase">Terms</h2>
                <p class="whitespace-pre-line" dir="auto">{{ $document->terms }}</p>
            </section>
        @endif
    </main>
</body>
</html>
