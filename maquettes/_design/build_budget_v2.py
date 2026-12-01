# -*- coding: utf-8 -*-
# Construit les maquettes du module budget v2 (SPEC_HE v2.0) a partir des maquettes existantes :
#  - budget_estimations.html : ecran אומדן תקציבי (le contenu du formulaire est remplace)
#  - budget_suivi.html       : ecran מעקב תקציבי (nouveau, base = budget.html)
#  - budget_synthese.html    : ecran תקציב מסכם (nouveau, base = budget.html)
# et met la nouvelle barre de navigation (maquette_menu_budget.inc) dans toutes les maquettes du budget.
# Donnees de demonstration (images du client, B16). Usage : python _design/build_budget_v2.py  (depuis maquettes/)
import re, io, os

def rd(p): return io.open(p, encoding='utf-8', newline='').read()
def wr(p, s): io.open(p, 'w', encoding='utf-8', newline='').write(s)

V2 = rd('_design/maquette_budget_v2.inc').rstrip('\r\n')
MENU = rd('_design/maquette_menu_budget.inc').rstrip('\r\n')

# en-tete identique aux autres ecrans du budget : logo, code projet, nom du projet, titre bleu (memes classes, sans les id que le JS de la page remplit)
HEAD = lambda title: ('<div class="v2-head"><div class="row alignCenter marginTop25"><div class="col-md-12"><a href="projects.php"><img src="images/davidnahmias_logo.png" width="170px" height="170px" /></a></div></div>'
                      '<div class="row marginTop15 title"><div class="col-md-12"><a class="text-decoration-none color-1A5276" href="projects.php">'
                      '<strong class="fontSize33 line-height-1em">B16</strong><div><span class="fontSize26 font-weight-bold font-family-david cursor-pointer">פרוייקט בלפור 16</span></div></a>'
                      '<div><span class="fontSize26 font-weight-bold font-family-david">' + title + '</span></div></div></div>'
                      '<div class="v2-sub">29.11.2026 | סכומים בש״ח לפני מע״מ</div>'
                      '<div class="v2-demo">מוקאפ — נתוני הדגמה בלבד, שום דבר לא נשמר</div></div>')

def row_offer(item, name, amount, pdf, note, sel=False, est=False):
    amt = '(' + amount + ')' if est else (amount if amount else '—')
    radio = '' if not amount else '<input type="radio" name="pick_' + item + '"' + (' checked' if sel else '') + '>'
    sup = name if est else '<span class="dots">⋮</span> <span class="sup">' + name + '</span>'
    cls = ' class="' + ('est' if est else ('sel' if sel else '')) + '"'
    pdfc = '—' if est else ('<span class="pdf">PDF</span>' if pdf else '<span class="pdf none">+ PDF</span>')
    return ('<tr' + cls + ' data-name="' + name + '" data-amount="' + amount + '"><td>' + radio + '</td><td>' + sup + '</td>'
            '<td class="num">' + amt + '</td><td>' + pdfc + '</td><td><span class="note" title="' + note + '">' + note + '</span></td></tr>')

def item_open(num, title, folder, rows, summary, chosen=True):
    tb = ''.join(rows)
    sumtxt = '<span class="v2-sumtxt">' + summary + '</span>'
    close = ' <span class="v2-btn green" onclick="v2open(\'m-close\')">סגור התקשרות</span>' if chosen else ''
    return ('<div class="v2-item"><div class="v2-item-h"><span class="t">' + num + ' | ' + title + '</span>'
            '<span class="fold" onclick="v2open(\'m-mat\')" title="חומר לתמחור">📁 (' + folder + ')</span><span class="menu" title="תפריט סעיף">⋯</span></div>'
            '<div class="v2-scroll"><table class="v2t"><tr><th style="width:56px">בחירה</th><th>ספק / אומדן</th><th class="num">סכום ₪</th><th>מסמך</th><th>הערה</th></tr>'
            + tb + '<tr class="addrow"><td colspan="5"><span class="add" onclick="v2open(\'m-sup\')">+ הוסף ספק</span></td></tr>'
            '<tr class="sum"><td colspan="5">' + sumtxt + close + '</td></tr></table></div></div>')

def item_closed(num, title, folder, sup, nofs, amount, hist, hid):
    h = ''.join('<tr class="hist" data-histof="' + hid + '" style="display:none"><td>' + a + '</td><td class="num">' + b + '</td><td>' + c + '</td><td>היסטוריה</td></tr>' for a, b, c in hist)
    return ('<div class="v2-item"><div class="v2-item-h"><span class="t">' + num + ' | ' + title + '</span>'
            '<span class="fold" onclick="v2open(\'m-mat\')" title="חומר לתמחור">📁 (' + folder + ')</span><span class="menu" title="תפריט סעיף (פתיחה מחדש)">⋯</span></div>'
            '<div class="v2-scroll"><table class="v2t"><tr><th>ספק</th><th class="num">סכום סופי</th><th>חוזה</th><th>היסטוריה</th></tr>'
            '<tr class="closed"><td><span class="dots">⋮</span> <span class="sup">' + sup + '</span> 🔒 — נבחר מתוך ' + nofs + ' הצעות</td>'
            '<td class="num">' + amount + ' ₪</td><td><span class="pdf">PDF</span></td><td><span class="add" data-hist="' + hid + '">⌄ (' + nofs + ')</span></td></tr>'
            + h + '</table></div></div>')

# fenetres : meme structure et memes classes que les popups du site (modal-content / modal-header avec btn-close a gauche du titre,
# libelles centres en gras, trait hr-popup, bouton שמור bleu (btn-primary) et בטל noir (bg-dark), centres)
def lab(t): return '<div class="marginTop5 fontSize13 font-weight-bold alignCenter">' + t + '</div>'
SAVE = ('<hr class="hr-popup"/><div class="marginTop15 marginBottom10 alignCenter" style="direction:rtl">'
        '<input type="button" class="btn btn-primary text-white font-weight-bold marginLeft10 v2-cancel" value="שמור" style="padding:.375rem .75rem!important;" />'
        '<input type="button" class="btn bg-dark text-white font-weight-bold v2-cancel" value="בטל" style="padding:.375rem .75rem!important;" /></div>')
def modal(mid, title, body, foot=SAVE):
    return ('<div class="v2-modal dir-rtl" id="' + mid + '"><div class="modal-dialog"><div class="modal-content"><div class="modal-header">'
            '<button type="button" class="btn-close btn-close-white-small x" aria-label="Close"></button><div class="modal-title">' + title + '</div></div>'
            '<div class="modal-body">' + body + foot + '</div></div></div></div>')
MODALS = (
  modal('m-item', 'סעיף חדש',
    lab('תיאור') + '<input type="text" placeholder="לדוגמה: ריצוף סלון">' + lab('אומדן ראשוני (אופציונלי)') + '<input type="text" placeholder="₪">'
    + lab('פרק (אופציונלי)') + '<select><option>כללי</option><option>פרקי המפרט הכללי — הרשימה הרשמית תתקבל מהלקוח</option></select>')
  + modal('m-sup', 'הוסף ספק',
    lab('1. תחום (מאגר תחומי הספקים הקיים)') + '<select><option>ריצוף וחיפוי</option><option>אלומיניום</option><option>חשמל</option></select>'
    + lab('2. ספק המשויך לתחום (מאגר הספקים הקיים)') + '<select><option>אבן ואריח</option><option>פסיפס ירושלים</option><option>ריצופי אופק</option></select>')
  + modal('m-mat', 'חומר לתמחור — ריצוף סלון',
    '<div class="v2-list"><div>📄 תוכנית ריצופים.pdf <span class="rm">הסר</span></div><div>📄 מפרט טכני.pdf <span class="rm">הסר</span></div><div>🔗 קישור לתיקיית Dropbox <span class="rm">הסר</span></div></div>'
    '<div class="marginTop15 alignCenter"><input type="button" class="btn btn-primary text-white font-weight-bold marginLeft10" value="+ הוסף קבצים" style="padding:.375rem .75rem!important;" />'
    '<input type="button" class="btn btn-primary text-white font-weight-bold" value="+ הוסף קישור" style="padding:.375rem .75rem!important;" /></div>',
    '<hr class="hr-popup"/><div class="marginTop15 marginBottom10 alignCenter" style="direction:rtl"><input type="button" class="btn bg-dark text-white font-weight-bold v2-cancel" value="סגור" style="padding:.375rem .75rem!important;" /></div>')
  + modal('m-close', 'סגירת התקשרות',
    lab('ספק נבחר') + '<input type="text" value="אבן ואריח" readonly>' + lab('סכום חוזה סופי ₪ (ברירת מחדל: סכום ההצעה)') + '<input type="text" value="42,000">'
    + lab('חוזה / הזמנת עבודה (PDF, אפשר להשלים מאוחר יותר)') + '<div class="alignCenter marginTop5"><span class="v2-btn">+ PDF</span></div>')
  + '<div class="v2-pop" id="v2-supmenu"><a href="#">📞 התקשר לספק</a><a href="#">✉️ שלח אימייל</a><a href="#">📇 פתח כרטיס ספק</a></div>')

EST = ('<div class="v2">' + HEAD('אומדן תקציבי') +
  # comme la page du site (budget_costs_eval.php) et les autres ecrans du budget : cadre vert centre (ajout + PDF), puis choix de langue centre
  '<div class="margin-top-10-x-auto alignCenter"><div id="div_btns" class="d-inline-flex flex-column align-items-center gap-2 bgColorBrown pt-3 px-3 pb-3 rounded-4" style="border-radius:10px;min-width:210px;font-size:16px;">'   # meme cadre que commandes.html
  '<div class="d-flex justify-content-center"><a href="maquettes/estimation_ajout.html" class="text-decoration-none" style="color:inherit">'
  '<div class="alignCenter border-black borderRadius10 padding-4x-4y bgColorWhite cursor-pointer"><i class="fa-solid fa-plus colorGrey"></i><br/><strong class="fontSize13">אומדן תקציבי</strong></div></a></div>'
  '<div class="text-center mt-2"><a class="text-decoration-none cursor-pointer d-flex flex-column align-items-center" href="#" onclick="return false;">'
  '<img src="images/file-pdf-solid.svg" width="50" height="30" alt="PDF Icon" /><strong class="font-family-david mt-1 text-center">דו\'\'ח</strong></a></div>'
  '</div></div>'
  '<div class="row marginTop20 alignCenter"><div class="col-12"><select id="v2-lang" class="width100 height35 border-color-initial" style="padding-left:10px;"><option value="HE">עברית</option><option value="EN">English</option></select></div></div>'
  '<div class="v2-tools" style="margin-top:16px"><span class="v2-btn prim" onclick="v2open(\'m-item\')">+ סעיף חדש</span>'
  '<a class="v2-btn" href="maquettes/budget_synthese.html">תקציב מסכם</a><a class="v2-btn" href="maquettes/budget_suivi.html">מעקב תקציבי</a></div>'
  '<div class="v2-chap">כללי</div>'
  + item_open('01', 'מערכת חשמל ותאורה', '0', [row_offer('01', 'אומדן ראשוני', '145,000', False, '', sel=True, est=True)], 'תקציב נבחר: אומדן — 145,000 ₪', chosen=False)
  + item_open('02', 'ריהוט סלון', '1', [row_offer('02', 'אומדן ראשוני', '65,000', False, '', sel=True, est=True)], 'תקציב נבחר: אומדן — 65,000 ₪', chosen=False)
  + '<div class="v2-chap">פרק 10 — עבודות ריצוף וחיפוי</div>'
  + item_closed('04', 'ריצוף סלון', '3', 'פסיפס ירושלים', '3', '74,000',
      [('אומדן ראשוני', '(85,000)', '—'), ('אבן ואריח', '82,000', 'PDF'), ('פסיפס ירושלים', '76,500', 'PDF'), ('ריצופי אופק', '79,000', '—')], 'h04')
  + item_open('05', 'ריצוף מרפסות', '1', [
      row_offer('05', 'אומדן ראשוני', '45,000', False, '', est=True),
      row_offer('05', 'אבן ואריח', '42,000', True, 'כולל הובלה', sel=True),
      row_offer('05', 'פסיפס ירושלים', '44,500', True, 'לאחר הנחה'),
      row_offer('05', 'ריצופי אופק', '46,000', False, 'ממתין למסמך')], 'תקציב נבחר: אבן ואריח — 42,000 ₪ | נבחר מתוך 3 הצעות')
  + '<div class="v2-chap">פרק 12 — עבודות אלומיניום</div>'
  + item_open('07', 'חלונות ודלתות חוץ', '2', [
      row_offer('07', 'אומדן ראשוני', '280,000', False, '', est=True),
      row_offer('07', 'אלומיניום הרכס', '265,000', True, 'כולל זכוכית בידודית', sel=True),
      row_offer('07', 'חלונות ארבל', '292,000', True, ''),
      row_offer('07', 'אלומיניום מודרן', '', False, 'ספק ללא סכום — אינו ניתן לבחירה')], 'תקציב נבחר: אלומיניום הרכס — 265,000 ₪ | נבחר מתוך 2 הצעות')
  + '</div>' + MODALS)

def srow(grp, title, sup, est, order, base, paid, pct):
    return ('<tr data-grp="' + grp + '" data-base="' + str(base) + '" data-paid="' + str(paid) + '"><td>' + title + '</td><td>' + sup + '</td>'
            '<td class="num">' + est + '</td><td class="num">' + order + '</td><td class="num">' + format(paid, ',') + '</td><td class="num rem"></td>'
            '<td class="num"><input class="pct" type="number" step="0.5" min="0" value="' + str(pct) + '"> %</td><td class="num over"></td><td class="num fc"></td></tr>')

def subrow(g, label):
    cols = '<td class="num base"></td><td></td>' if g == 'o' else '<td></td><td class="num base"></td>'   # ouverts : sous אומדן/הצעה ; fermes : sous הזמנה סגורה
    return '<tr class="sub" data-subof="' + g + '"><td colspan="2">' + label + '</td>' + cols + '<td class="num paid"></td><td class="num rem"></td><td></td><td class="num over"></td><td class="num fc"></td></tr>'

SUIVI = ('<div class="v2">' + HEAD('מעקב תקציבי') +
  '<div class="v2-tools"><a class="v2-btn" href="maquettes/budget_estimations.html">אומדן תקציבי</a><a class="v2-btn" href="maquettes/budget_synthese.html">תקציב מסכם</a></div>'
  '<div class="v2-kpi"><b>התקדמות כספית</b> — 3 מתוך 7 סעיפים בהתקשרות סגורה (43%)</div>'
  '<div class="v2-bar"><span style="width:32.4%;background:#2e7d32"></span><span style="width:21.2%;background:#9cc28a"></span><span style="width:46.4%;background:#c9d3dc"></span></div>'
  '<div class="v2-legend"><span><i style="background:#2e7d32"></i>שולם 360,500</span><span><i style="background:#9cc28a"></i>סגור שלא שולם 235,500</span><span><i style="background:#c9d3dc"></i>פתוח 517,000</span></div>'
  '<div class="v2-scroll" style="margin-top:12px"><table class="v2t" id="v2-suivi"><tr><th>סעיף</th><th>ספק</th><th class="num">אומדן / הצעה פתוחה</th><th class="num">הזמנה סגורה</th><th class="num">שולם</th><th class="num">יתרה</th><th class="num">חריגה %</th><th class="num">חריגה ₪</th><th class="num">תחזית סופית</th></tr>'
  '<tr class="grp"><td colspan="9">התקשרויות סגורות</td></tr>'
  + srow('c', 'יציקת תקרות וקירות', 'אופק עבודות בטון', '', '420,000', 420000, 210000, 10)
  + srow('c', 'מערכות מים וביוב', 'מעיין מערכות מים', '', '102,000', 102000, 76500, 10)
  + srow('c', 'ריצוף סלון', 'פסיפס ירושלים <span class="small">נבחר מתוך 3 הצעות</span>', '', '74,000', 74000, 74000, 10)
  + subrow('c', 'סה״כ סגורים')
  + '<tr class="grp"><td colspan="9">סעיפים פתוחים</td></tr>'
  + srow('o', 'מערכת חשמל ותאורה', 'אומדן', '(145,000)', '', 145000, 0, 20)
  + srow('o', 'ריצוף מרפסות', 'אבן ואריח <span class="small">נבחר מתוך 3 הצעות</span>', '42,000', '', 42000, 0, 20)
  + srow('o', 'חלונות ודלתות חוץ', 'אלומיניום הרכס <span class="small">נבחר מתוך 2 הצעות</span>', '265,000', '', 265000, 0, 20)
  + srow('o', 'ריהוט סלון', 'אומדן', '(65,000)', '', 65000, 0, 20)
  + subrow('o', 'סה״כ פתוחים')
  + '<tr class="tot"><td colspan="2">סה״כ</td><td class="num base" colspan="2"></td><td class="num paid"></td><td class="num rem"></td><td></td><td class="num over"></td><td class="num fc"></td></tr>'
  '</table></div><div class="v2-foot" id="v2-foot"></div>'
  '<div class="small" style="margin-top:8px">חריגה = יתרה × אחוז / 100 ; תחזית = בסיס + חריגה. האחוז ניתן לעריכה ישירה (בדוגמה: חישוב מיידי, לא נשמר).</div></div>')

def syn(title, sup, sub, amount, cls):
    return '<tr class="' + cls + '"><td>' + title + '</td><td>' + sup + ('<span class="small">' + sub + '</span>' if sub else '') + '</td><td class="num">' + amount + '</td></tr>'

SYN = ('<div class="v2">' + HEAD('תקציב מסכם') +
  '<div class="v2-tools"><a class="v2-btn" href="maquettes/budget_estimations.html">אומדן תקציבי</a><a class="v2-btn" href="maquettes/budget_suivi.html">מעקב תקציבי</a></div>'
  '<div class="v2-scroll"><table class="v2t"><tr><th>סעיף</th><th>קבלן / ספק</th><th class="num">סכום ₪</th></tr>'
  + syn('יציקת תקרות וקירות', 'אופק עבודות בטון', 'הזמנה קיימת', '420,000', 'closed')
  + syn('מערכות מים וביוב', 'מעיין מערכות מים', 'הזמנה קיימת', '102,000', 'closed')
  + syn('ריצוף סלון', 'פסיפס ירושלים', 'נבחר מתוך 3 הצעות', '74,000', 'closed')
  + syn('מערכת חשמל ותאורה', 'אומדן', '', '(145,000)', 'est')
  + syn('ריצוף מרפסות', 'אבן ואריח', 'נבחר מתוך 3 הצעות', '42,000', 'sel')
  + syn('חלונות ודלתות חוץ', 'אלומיניום הרכס', 'נבחר מתוך 2 הצעות', '265,000', 'sel')
  + syn('ריהוט סלון', 'אומדן', '', '(65,000)', 'est')
  + '<tr class="tot"><td colspan="2">סה״כ</td><td class="num">1,113,000</td></tr></table></div>'
  '<div class="v2-legend" style="margin-top:8px"><span><i style="background:#e8f5e9;border:1px solid #9cc28a"></i>חוזה סגור</span><span><b>הצעה נבחרת</b> (שורה רגילה)</span><span>(אפור בסוגריים) אומדן</span></div></div>')

def set_form(html, content):
    a = html.index('<form method="post" action="" class="form-inline">'); a2 = html.index('>', a) + 1
    b = html.index('</form>', a2)
    return html[:a2] + content + html[b:]

def put_block(html, bid, block, before_body=True):
    a = html.find('<style id="' + bid + '">')
    if a >= 0:
        b = html.index('</script>', a) + len('</script>')
        return html[:a] + block + html[b:]
    i = html.index('</body>')
    return html[:i] + block + html[i:]

def drop_block(html, bid):
    a = html.find('<style id="' + bid + '">')
    if a < 0: return html
    b = html.index('</script>', a) + len('</script>')
    return html[:a] + html[b:]

# 1. les 3 ecrans
base = rd('budget.html')
for name, content in [('budget_suivi.html', SUIVI), ('budget_synthese.html', SYN)]:
    h = set_form(base, content)
    h = put_block(h, 'maquette-budget-v2', V2)
    h = re.sub(r'<title>[^<]*</title>', '<title>DNE</title>', h, count=1)
    wr(name, h)
h = rd('budget_estimations.html')
h = drop_block(h, 'maquette-estimations-lang')   # le nouvel ecran est tout en hebreu (SPEC §3)
h = h.replace('<input type="hidden" id="lang_screen" value="HE" /><!-- le code de design des maquettes rhabille la page apres un changement de langue quand ce champ existe -->', '')
h = re.sub(r'<template id="mq-est-(HE|EN)">.*?</template>', '', h, flags=re.S)
h = set_form(h, EST)
h = put_block(h, 'maquette-budget-v2', V2)
wr('budget_estimations.html', h)

# formulaire d'ajout d'אומדן : plus de popup ni de modes -> on retire le tri ajoute un moment (bloc maquette-estim-mode)
wr('estimation_ajout.html', drop_block(rd('estimation_ajout.html'), 'maquette-estim-mode'))

# cadre des boutons plus ergonomique : toutes les maquettes du budget qui ont un cadre #div_btns
ERGO = rd('_design/maquette_btns_ergo.inc').rstrip(chr(13) + chr(10))
for f in sorted(os.listdir('.')):
    if f.endswith('.html') and not f.startswith('_'):
        h = rd(f)
        if '<style id="maquette-menu-budget">' in h and 'id="div_btns"' in h: wr(f, put_block(h, 'maquette-btns-ergo', ERGO)); print('  boutons :', f)

# ordre des boutons : « שמור » toujours a droite de « ביטול / בטל », dans TOUTES les maquettes (budget et taches)
ORDRE = rd('_design/maquette_ordre_boutons.inc').rstrip(chr(13) + chr(10))
no = 0
for f in sorted(os.listdir('.')):
    if f.endswith('.html') and not f.startswith('_') and f not in ('index.html', 'galerie.html', 'voir.html'):
        h = rd(f)
        if '</body>' in h: wr(f, put_block(h, 'maquette-ordre-boutons', ORDRE)); no += 1
print('ordre des boutons :', no, 'maquettes')

# 2. nouvelle barre de navigation dans toutes les maquettes du budget
n = 0
for f in sorted(os.listdir('.')):
    if f.endswith('.html'):
        s = rd(f)
        if '<style id="maquette-menu-budget">' in s:
            wr(f, put_block(s, 'maquette-menu-budget', MENU)); n += 1
print('ecrans: budget_estimations, budget_suivi, budget_synthese | barre mise a jour dans', n, 'maquettes')
