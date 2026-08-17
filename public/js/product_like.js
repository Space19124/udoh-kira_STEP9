document.addEventListener('DOMContentLoaded',function(){
    const likeBtn = document.getElementById('like-btn');

    if(likeBtn) {
        likeBtn.addEventListener('click',function(){
            const productId = this.getAttribute('data-product-id');
            const url = `/products/detail/${productId}`;
            const method = this.style.color === 'yellow' ? 'DELETE' : 'POST';

            fetch(url,{
                method: method,
                headers:{
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type':'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('like-count').textContent = data.like_count;

                    if(method == 'POST'){
                        this.style.color = 'yellow';
                    } else {
                        this.style.color = '';
                    }
                });
        });
    }
});