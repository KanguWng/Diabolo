import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

document.addEventListener('DOMContentLoaded', () => {
    /**********COMENTARIOS ************/
    const comments = document.querySelectorAll('.comments-post');
    const icons = document.querySelectorAll('.icon-comment');

    icons.forEach((icon, index) => {
        icon.addEventListener('click', () => {
            comments[index].classList.toggle('show');
        });
    });

    /*****************LIKES***********/
    document.querySelectorAll('.icon-like').forEach(icon => {
        icon.addEventListener('click', async () => {
            const postId = icon.dataset.post;

            const response = await fetch(`/posts/${postId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            const svg = icon.querySelector('svg');
            const span = icon.querySelector('span');

            svg.setAttribute('fill', data.liked ? 'red' : 'none');
            span.textContent = data.total;
        });
    });
});

