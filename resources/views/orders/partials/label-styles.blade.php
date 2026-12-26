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
    .label-foot { margin-top: auto; }
    .label-pay { display: flex; justify-content: space-between; align-items: center; gap: 1em; padding: 0.5em 0.7em; background: #000; color: #fff; border-radius: 0.3em; font-weight: 700; }
    .label-pay strong { font-size: 1.6em; white-space: nowrap; }
    .label-message, .receipt-message { text-align: center; font-weight: 700; }
    .label-message { margin-top: 0.4em; }

    @media print {
        .label-sheet { margin: 0; }
        .label-sheet + .label-sheet { break-before: page; }
        .receipt-message { font-size: 8px; margin-top: 2px; flex-shrink: 0; }
    }
</style>
