from pathlib import Path
p = Path('app/Http/Controllers/DashboardController.php')
text = p.read_text(encoding='utf-8-sig')
print(repr(text[:200]))
for i, line in enumerate(text.splitlines(), 1):
    if 'DashboardController' in line or 'admin' in line:
        print(f"{i}: {line!r}")
