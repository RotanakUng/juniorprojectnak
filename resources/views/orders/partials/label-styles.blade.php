{{-- Styles for the Settings label options. The Classic design itself is styled by the print pages. --}}
<style>
    /* Sizes are in em, so label-fit can shrink a whole label by changing its font size */
    .label-sheet {
        width: 80mm; height: 80mm; margin: 24px auto; padding: 2.5mm; overflow: hidden;
        display: flex; flex-direction: column; gap: 0.6em;
        background: #fff; color: #000; border: 1.2px solid #000;
        font-family: Arial, Helvetica, sans-serif; font-size: 10px; line-height: 1.2; overflow-wrap: anywhere;
    }
    .label-sheet > * { flex-shrink: 0; }
    .label-head { display: flex; justify-content: space-between; align-items: center; gap: 1em; padding-bottom: 0.5em; border-bottom: 1.5px solid #000; }
    .label-brand { display: flex; align-items: center; gap: 0.5em; font-weight: 700; }
    .label-brand img { width: 2.2em; height: 2.2em; object-fit: cover; border-radius: 0.4em; }
    .label-order { text-align: right; white-space: nowrap; }
    .label-order strong { display: block; font-size: 1.3em; }
    .label-order span { font-size: 0.85em; }
    .label-to { display: flex; flex-direction: column; gap: 0.35em; font-weight: 700; }
    .label-name { font-size: 2.1em; }
    .label-phone { font-size: 2.6em; }
    .label-address { font-size: 1.9em; white-space: pre-line; }
    .label-design-simple .label-to { flex-grow: 1; justify-content: center; gap: 0.7em; }
    .label-items { padding-top: 0.5em; border-top: 1px solid #000; }
    .label-item { display: flex; justify-content: space-between; gap: 1em; font-size: 1.05em; }
    .label-price { white-space: nowrap; }
    .label-foot { margin-top: auto; }
    .label-pay { display: flex; justify-content: space-between; align-items: center; gap: 1em; padding: 0.5em 0.7em; background: #000; color: #fff; border-radius: 0.3em; font-weight: 700; }
    .label-pay i { font-style: normal; }
    .label-pay strong { font-size: 1.6em; white-space: nowrap; }
    .label-message, .receipt-message { text-align: center; font-weight: 700; }
    .label-message { margin-top: 0.4em; }

    /* Elegant */
    .label-design-elegant { padding: 4mm; border: 4px double #000; font-family: 'Palatino Linotype', Palatino, 'Times New Roman', serif; text-align: center; }
    .label-design-elegant .label-head { flex-direction: column; gap: 0.35em; padding-bottom: 0.7em; border-bottom-width: 1px; }
    .label-design-elegant .label-brand { flex-direction: column; gap: 0.2em; font-size: 1.15em; font-weight: 400; letter-spacing: 0.28em; text-transform: uppercase; }
    .label-design-elegant .label-order { font-style: italic; }
    .label-design-elegant .label-order strong { display: inline; font-size: 1em; }
    .label-design-elegant .label-name { font-size: 2.2em; font-style: italic; }
    .label-design-elegant .label-phone { font-size: 2.2em; letter-spacing: 0.05em; }
    .label-design-elegant .label-address { font-size: 1.6em; font-weight: 400; }
    .label-design-elegant .label-pay { padding: 0.45em 0; background: none; color: #000; border-top: 1px solid #000; border-bottom: 1px solid #000; border-radius: 0; }
    .label-design-elegant .label-message { font-style: italic; font-weight: 400; }

    /* Perfume */
    .label-design-perfume { padding: 4.5mm; border: 2px solid #000; border-radius: 7mm; outline: 1px solid #000; outline-offset: -2.2mm; font-family: 'Trebuchet MS', Verdana, sans-serif; }
    .label-design-perfume .label-head { border-bottom: 1.5px dotted #000; }
    .label-design-perfume .label-to { position: relative; display: block; padding-right: 7em; min-height: 8.6em; }
    .label-design-perfume .label-bottle { position: absolute; top: 0.3em; right: 0.3em; width: 6em; height: 8em; }
    .label-design-perfume .label-phone { font-size: 2.1em; }
    .label-design-perfume .label-address { font-size: 1.6em; }
    .label-design-perfume .label-items { border-top: 1.5px dotted #000; }
    .label-design-perfume .label-pay { padding: 0.5em 1.2em; border-radius: 2em; }

    /* Bold */
    .label-design-bold { padding: 0 2.5mm 2.5mm; border-width: 3px; }
    .label-design-bold .label-head { margin: 0 -2.5mm; padding: 0.7em 2.5mm; background: #000; color: #fff; border: 0; }
    .label-design-bold .label-brand { font-family: 'Arial Black', Arial, sans-serif; font-size: 1.15em; text-transform: uppercase; }
    .label-design-bold .label-name { text-transform: uppercase; }
    .label-design-bold .label-phone { font-family: 'Arial Black', Arial, sans-serif; font-size: 3.1em; line-height: 1.1; }
    .label-design-bold .label-items { border-top-width: 3px; }
    .label-design-bold .label-pay { background: none; color: #000; border: 3px solid #000; border-radius: 0; }

    /* Shipping */
    .label-design-shipping { padding: 0; gap: 0; border-width: 2px; }
    .label-design-shipping .label-head { padding: 0.6em 0.9em; border-bottom: 2px solid #000; }
    .label-design-shipping .label-to { position: relative; flex-grow: 1; justify-content: center; padding: 0.6em 0.9em 0.6em 3.6em; }
    .label-design-shipping .label-to::before { content: 'TO'; position: absolute; inset: 0 auto 0 0; width: 2.7em; display: flex; align-items: center; justify-content: center; background: #000; color: #fff; font-size: 1em; }
    .label-design-shipping .label-items { padding: 0.5em 0.9em; border-top: 2px solid #000; }
    .label-design-shipping .label-foot { margin: 0; }
    .label-design-shipping .label-pay { padding: 0; align-items: stretch; background: none; color: #000; border-top: 2px solid #000; border-radius: 0; }
    .label-design-shipping .label-pay span { padding: 0.3em 0.8em; border-right: 2px solid #000; }
    .label-design-shipping .label-pay b { display: block; font-size: 2.2em; line-height: 1.1; white-space: nowrap; }
    .label-design-shipping .label-pay i { display: none; }
    .label-design-shipping .label-pay strong { display: flex; align-items: center; padding-right: 0.5em; }
    .label-design-shipping .label-message { margin: 0; padding: 0.35em; border-top: 2px solid #000; }

    /* Receipt */
    .label-design-receipt { border: 1.5px dashed #000; font-family: 'Courier New', Courier, monospace; font-weight: 700; }
    .label-design-receipt .label-head { border-bottom: 1.5px dashed #000; }
    .label-design-receipt .label-brand { text-transform: uppercase; }
    .label-design-receipt .label-items { border-top: 1.5px dashed #000; }
    .label-design-receipt .label-pay { padding: 0.5em 0 0; background: none; color: #000; border-top: 1.5px dashed #000; border-radius: 0; }

    @media print {
        .label-sheet { margin: 0; }
        .label-sheet + .label-sheet { break-before: page; }
        .receipt-message { font-size: 8px; margin-top: 2px; flex-shrink: 0; }
    }
</style>
