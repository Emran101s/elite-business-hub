<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\View\View;

class DocumentPrintController extends Controller
{
    public function __invoke(Document $document): View
    {
        return view('documents.print', [
            'document' => $document,
            'client' => $document->client_snapshot ?? $document->currentClientDetails(),
            'totals' => $document->totals(),
            'company' => array_filter(config('orbit.company')),
        ]);
    }
}
