// Inisialisasi logika seret dan lepas (Drag and Drop) kartu blok pada desktop dan perangkat sentuh
export const initBlockDragDrop = (onReorderCallback) => {
    let draggedCard = null;
    let touchStartY = 0;
    let touchCurrentCard = null;

    // 1. Pengendali Drag-and-Drop Desktop (HTML5 Drag API)
    document.addEventListener('dragstart', (e) => {
        const card = e.target.closest('.blok-item-card');
        if (!card) return;

        draggedCard = card;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', card.dataset.blockId || '');

        setTimeout(() => {
            card.classList.add('opacity-40', 'border-dashed', 'border-[#1D2F8C]', 'scale-[0.99]');
        }, 0);
    });

    document.addEventListener('dragover', (e) => {
        if (!draggedCard) return;
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';

        const targetCard = e.target.closest('.blok-item-card');
        const container = e.target.closest('.blok-items-list');
        if (!targetCard || !container || targetCard === draggedCard) return;

        const bounding = targetCard.getBoundingClientRect();
        const offset = e.clientY - bounding.top;
        if (offset > bounding.height / 2) {
            targetCard.after(draggedCard);
        } else {
            targetCard.before(draggedCard);
        }
    });

    document.addEventListener('dragend', () => {
        if (!draggedCard) return;
        draggedCard.classList.remove('opacity-40', 'border-dashed', 'border-[#1D2F8C]', 'scale-[0.99]');
        const container = draggedCard.closest('.blok-items-list');
        draggedCard = null;

        if (container && typeof onReorderCallback === 'function') {
            onReorderCallback(container);
        }
    });

    // 2. Pengendali Drag-and-Drop Layar Sentuh (Mobile Touch API)
    document.addEventListener('touchstart', (e) => {
        const handle = e.target.closest('[data-drag-handle="true"]');
        if (!handle) return;

        const card = handle.closest('.blok-item-card');
        if (!card) return;

        touchCurrentCard = card;
        touchStartY = e.touches[0].clientY;
        card.classList.add('ring-2', 'ring-[#1D2F8C]', 'bg-blue-50/50');
    }, { passive: true });

    document.addEventListener('touchmove', (e) => {
        if (!touchCurrentCard) return;

        const touch = e.touches[0];
        const elementUnderPoint = document.elementFromPoint(touch.clientX, touch.clientY);
        if (!elementUnderPoint) return;

        const targetCard = elementUnderPoint.closest('.blok-item-card');
        const container = touchCurrentCard.closest('.blok-items-list');
        if (!targetCard || !container || targetCard === touchCurrentCard) return;

        const bounding = targetCard.getBoundingClientRect();
        if (touch.clientY > bounding.top + bounding.height / 2) {
            targetCard.after(touchCurrentCard);
        } else {
            targetCard.before(touchCurrentCard);
        }
    }, { passive: true });

    document.addEventListener('touchend', () => {
        if (!touchCurrentCard) return;

        touchCurrentCard.classList.remove('ring-2', 'ring-[#1D2F8C]', 'bg-blue-50/50');
        const container = touchCurrentCard.closest('.blok-items-list');
        touchCurrentCard = null;

        if (container && typeof onReorderCallback === 'function') {
            onReorderCallback(container);
        }
    });
};

export default initBlockDragDrop;

