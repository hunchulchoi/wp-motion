import re

with open('docs/benchmarks.md', 'r', encoding='utf-8') as f:
    text = f.read()

lines = text.split('\n')
html_parts = []
current_list = None
in_table = False
table_header_done = False

def close_list():
    global current_list
    if current_list:
        html_parts.append(f'</{current_list}>')
        current_list = None

for line in lines:
    line_str = line.strip()
    if not line_str:
        close_list()
        if in_table:
            html_parts.append('</tbody></table>')
            in_table = False
            table_header_done = False
        continue

    # Table
    if line_str.startswith('|') and line_str.endswith('|'):
        close_list()
        cols = [c.strip() for c in line_str.split('|')[1:-1]]
        if all(re.match(r'^:?-+:?$', c) for c in cols):
            table_header_done = True
            continue
        if not in_table:
            in_table = True
            html_parts.append('<table border="1" cellpadding="8" style="border-collapse:collapse; width:100%; margin: 16px 0;">')
            html_parts.append('<thead><tr style="background:#f3f4f6;">' + ''.join(f'<th>{c}</th>' for c in cols) + '</tr></thead><tbody>')
        else:
            html_parts.append('<tr>' + ''.join(f'<td>{c}</td>' for c in cols) + '</tr>')
        continue
    elif in_table:
        html_parts.append('</tbody></table>')
        in_table = False
        table_header_done = False

    # Headings
    if line_str.startswith('# '):
        close_list()
        html_parts.append(f'<h1>{line_str[2:]}</h1>')
    elif line_str.startswith('## '):
        close_list()
        html_parts.append(f'<h2>{line_str[3:]}</h2>')
    elif line_str.startswith('### '):
        close_list()
        html_parts.append(f'<h3>{line_str[4:]}</h3>')
    elif line_str.startswith('#### '):
        close_list()
        html_parts.append(f'<h4>{line_str[5:]}</h4>')
    elif line_str.startswith('> '):
        close_list()
        html_parts.append(f'<blockquote><p>{line_str[2:]}</p></blockquote>')
    elif line_str.startswith('---'):
        close_list()
        html_parts.append('<hr/>')
    elif line_str.startswith('- ') or line_str.startswith('* '):
        if current_list != 'ul':
            close_list()
            current_list = 'ul'
            html_parts.append('<ul>')
        html_parts.append(f'<li>{line_str[2:]}</li>')
    elif re.match(r'^\d+\.\s', line_str):
        if current_list != 'ol':
            close_list()
            current_list = 'ol'
            html_parts.append('<ol>')
        item_text = re.sub(r'^\d+\.\s', '', line_str)
        html_parts.append(f'<li>{item_text}</li>')
    else:
        close_list()
        html_parts.append(f'<p>{line_str}</p>')

close_list()
if in_table:
    html_parts.append('</tbody></table>')

raw_html = '\n'.join(html_parts)
# Format bold, links, code
raw_html = re.sub(r'\*\*(.*?)\*\*', r'<strong>\1</strong>', raw_html)
raw_html = re.sub(r'\[(.*?)\]\((.*?)\)', r'<a href="\2" target="_blank">\1</a>', raw_html)
raw_html = re.sub(r'`(.*?)`', r'<code>\1</code>', raw_html)

final_html = f'<div>{raw_html}</div>'

with open('docs/benchmarks.html', 'w', encoding='utf-8') as f:
    f.write(final_html)

print('Updated docs/benchmarks.html cleanly, len:', len(final_html))
