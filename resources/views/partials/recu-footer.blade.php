@php
    use App\Models\Infocabinet;
    $cabFooter = null;
    if (isset($cabinetId)) {
        $cabFooter = Infocabinet::find($cabinetId);
    } elseif (isset($cabinet) && is_object($cabinet) && $cabinet instanceof Infocabinet) {
        $cabFooter = $cabinet;
    }
    if (!$cabFooter) {
        $cabFooter = Infocabinet::first();
    }
@endphp
@php
    $piedImageBase64 = null;
    if ($cabFooter && !empty($cabFooter->pied_image) && file_exists(public_path($cabFooter->pied_image))) {
        try {
            $ext = strtolower(pathinfo($cabFooter->pied_image, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg','jpeg']) ? 'image/jpeg' : 'image/png';
            $piedImageBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents(public_path($cabFooter->pied_image)));
        } catch (\Exception $e) {}
    }
@endphp
@if($piedImageBase64)
<div class="doc-image-footer">
    <img src="{{ $piedImageBase64 }}" alt="Pied de page">
</div>
@elseif($cabFooter && $cabFooter->piedPage)
<div class="footer" style="text-align: center; margin-top: 30px; padding-top: 10px; border-top: 1px solid #ccc; font-size: 10px; color: #555;">
    {{ $cabFooter->piedPage }}
</div>
@else
<div class="footer" style="margin-top: 30px;"></div>
@endif
