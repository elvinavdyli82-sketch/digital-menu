document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.filter-btn');
  const categories = document.querySelectorAll('.menu-category');
  buttons.forEach(button => {
    button.addEventListener('click', () => {
      buttons.forEach(item => item.classList.remove('active'));
      button.classList.add('active');
      const filter = button.dataset.filter;
      categories.forEach(category => {
        category.hidden = filter !== 'all' && category.dataset.category !== filter;
      });
    });
  });
});
