<script>
    // Shrink a label's text until everything fits, so long details are not cut off
    document.querySelectorAll('.label-sheet').forEach(function (sheet) {
        // 1px of slack, because browsers round these sizes
        const overflows = () => sheet.scrollHeight > sheet.clientHeight + 1 || sheet.scrollWidth > sheet.clientWidth + 1;
        for (let size = 9.75; size >= 5 && overflows(); size -= 0.25) {
            sheet.style.fontSize = size + 'px';
        }
    });
</script>
