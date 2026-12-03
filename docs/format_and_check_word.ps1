$ErrorActionPreference = 'Stop'
$documentPath = Join-Path $PSScriptRoot 'Dokumen_Kebutuhan_Sistem_ERIR.docx'
$pdfPath = Join-Path $PSScriptRoot 'Dokumen_Kebutuhan_Sistem_ERIR.pdf'
$wordApp = $null
$wordDocument = $null
try {
    $wordApp = New-Object -ComObject Word.Application
    $wordApp.Visible = $false
    $wordApp.DisplayAlerts = 0
    $wordDocument = $wordApp.Documents.Open($documentPath, $false, $false)
    $wordDocument.Repaginate()
    foreach ($toc in $wordDocument.TablesOfContents) {
        $toc.Update()
    }
    $wordDocument.Fields.Update() | Out-Null
    $wordDocument.Repaginate()
    foreach ($toc in $wordDocument.TablesOfContents) {
        $toc.UpdatePageNumbers()
    }
    foreach ($section in $wordDocument.Sections) {
        foreach ($footer in $section.Footers) {
            $footer.Range.Fields.Update() | Out-Null
        }
    }
    $wordDocument.Save()
    $wordDocument.ExportAsFixedFormat($pdfPath, 17)
    $pageCount = $wordDocument.ComputeStatistics(2)
    $pageRows = @()
    for ($pageIndex = 1; $pageIndex -le $pageCount; $pageIndex++) {
        $startRange = $wordDocument.GoTo(1, 1, $pageIndex)
        if ($pageIndex -lt $pageCount) {
            $endRange = $wordDocument.GoTo(1, 1, ($pageIndex + 1))
            $pageText = $wordDocument.Range($startRange.Start, $endRange.Start).Text
        } else {
            $pageText = $wordDocument.Range($startRange.Start, $wordDocument.Content.End).Text
        }
        $cleanText = ($pageText -replace '[\x00-\x08\x0B-\x1F]', ' ').Trim()
        $pageRows += [pscustomobject]@{
            page = $pageIndex
            chars = $cleanText.Length
            text = $cleanText
        }
    }
    $reviewPath = Join-Path $PSScriptRoot 'word_page_review.json'
    $pageRows |
        ConvertTo-Json -Depth 4 |
        Set-Content -Encoding UTF8 -LiteralPath $reviewPath
    [pscustomobject]@{
        pages = $pageCount
        words = $wordDocument.ComputeStatistics(0)
        tables = $wordDocument.Tables.Count
        contents = $wordDocument.TablesOfContents.Count
        pdf = $pdfPath
    } | ConvertTo-Json
} finally {
    if ($null -ne $wordDocument) {
        $wordDocument.Close($false)
    }
    if ($null -ne $wordApp) {
        $wordApp.Quit()
    }
}
