$(() => {
    const text = 'Люблю путешествовать по Монголии и Бурятии!!!'
    let i = 0;
    let elem = $(".main-text");

    function t() {
        if (i < text.length) {
            elem.html(`${elem.html()}${text.charAt(i)}`);
            i++;
            setTimeout(t, 170)
        } else {
            setTimeout(() => { 
                i=0;
                elem.html("");
                t()
            }, 300)
        }
    }; t()
})