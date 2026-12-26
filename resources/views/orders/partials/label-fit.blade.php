<script>
    // Shrink a label's text until everything fits, so a long address is never cut off
    document.querySelectorAll('.label-sheet').forEach(function (sheet) {
        for (let size = 10; size > 5 && sheet.scrollHeight > sheet.clientHeight; size -= 0.25) {
            sheet.style.fontSize = size + 'px';
        }
    });
</script>
