$p = 'D:\xampp\htdocs\codeigniter - Copy\public\css\member.css'
$c = Get-Content $p -Raw

$c = $c -replace [regex]::Escape('.plan-btn {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.plan-card.selected .plan-btn)', ''
$c = $c -replace [regex]::Escape('.plan-card.selected .plan-btn {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.plan-card.selected .plan-btn:hover)', ''
$c = $c -replace [regex]::Escape('.plan-card.selected .plan-btn:hover {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.saved-note)', ''
$c = $c -replace [regex]::Escape('.saved-note {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.saved-note.show)', ''
$c = $c -replace [regex]::Escape('.saved-note.show {')+'.*?'+[regex]::Escape('}')+'(?=\s*/\*)', ''

$c = $c -replace [regex]::Escape('.compare-grid {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row)', ''
$c = $c -replace [regex]::Escape('.compare-row {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row:last-child)', ''
$c = $c -replace [regex]::Escape('.compare-row:last-child {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row.head)', ''
$c = $c -replace [regex]::Escape('.compare-row.head {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row.head span:not\(:first-child\))', ''
$c = $c -replace [regex]::Escape('.compare-row.head span:not(:first-child) {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row span:first-child)', ''
$c = $c -replace [regex]::Escape('.compare-row span:first-child {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row span:not\(:first-child\))', ''
$c = $c -replace [regex]::Escape('.compare-row span:not(:first-child) {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row .yes)', ''
$c = $c -replace [regex]::Escape('.compare-row .yes {')+'.*?'+[regex]::Escape('}')+'(?=\s*\.compare-row .no)', ''
$c = $c -replace [regex]::Escape('.compare-row .no {')+'.*?'+[regex]::Escape('}')+'(?=\s*@media)', ''
$c = $c -replace '@media \(max-width: 700px\) \{\s*\.compare-row \{[^}]*\}\s*\.compare-row span:not\(:first-child\) \{[^}]*\}\s*\.compare-row\.head \{[^}]*\}\s*\}', ''

$c = $c -replace [regex]::Escape('/* --- Membership plans: compare grid --- */')+'\s*', ''

Set-Content $p $c
