
const button = document.querySelector('[data-download]');
button.addEventListener('click', function(e) {
    const size = this.dataset.size;
	if(window.confirm(`ファイルサイズは${size}です。ダウンロードしてよろしいですか？`)){
        //既定の処理が実行される
	}else{
        e.preventDefault();
    }
});