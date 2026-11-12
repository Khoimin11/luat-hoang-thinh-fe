let suppressClick = false;

export function dismissOnOutsideClick({ isOpen, contains, close }) {
  const isOutside = (event) => isOpen() && !contains(event.target);

  document.addEventListener('pointerdown', (event) => {
    suppressClick = false;
    if (!isOutside(event)) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    suppressClick = true;
    close();
  }, { capture: true });

  document.addEventListener('click', (event) => {
    if (suppressClick && event.detail > 0) {
      suppressClick = false;
      event.preventDefault();
      event.stopImmediatePropagation();
      return;
    }
    if (!isOutside(event)) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    close();
  }, { capture: true });
}
