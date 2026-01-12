from pathlib import Path
path = Path('resources/views/tickets/show.blade.php')
text = path.read_text()
start = text.index('    <div class="shell">')
end = text.rindex('<div style="margin-top:16px;">')
end = text.index('</div>', end)
end = text.index('</div>', end)  # closing card
end = text.index('</div>', end)  # closing inner shell block
replacement = "    <div class=\"shell\">\n      <div class=\"ticket-board\">..."  # placeholder
