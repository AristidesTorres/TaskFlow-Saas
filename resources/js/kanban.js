const initKanbanBoard = () => {
    const board = document.querySelector('[data-kanban-board]');

    if (!board) {
        return;
    }

    const reorderUrl = board.dataset.reorderUrl;
    const csrf = board.dataset.csrf;
    let draggedCard = null;

    const columnBodies = board.querySelectorAll('[data-column-body]');

    board.addEventListener('dragstart', (event) => {
        const card = event.target.closest('[data-task-card]');
        if (!card) {
            return;
        }

        draggedCard = card;
        card.classList.add('opacity-50', 'ring', 'ring-indigo-200');
        event.dataTransfer.effectAllowed = 'move';
    });

    board.addEventListener('dragend', () => {
        if (!draggedCard) {
            return;
        }

        draggedCard.classList.remove('opacity-50', 'ring', 'ring-indigo-200');
        persistOrder();
        draggedCard = null;
    });

    columnBodies.forEach((body) => {
        body.addEventListener('dragover', (event) => {
            if (!draggedCard) {
                return;
            }

            event.preventDefault();

            const afterElement = getDragAfterElement(body, event.clientY);
            if (!afterElement) {
                body.appendChild(draggedCard);
            } else if (afterElement !== draggedCard) {
                body.insertBefore(draggedCard, afterElement);
            }

            const column = body.closest('[data-column]');
            if (column) {
                draggedCard.dataset.statusId = column.dataset.column;
            }
        });
    });

    const getDragAfterElement = (container, y) => {
        const draggableElements = [...container.querySelectorAll('[data-task-card]:not(.opacity-50)')];

        return draggableElements.reduce(
            (closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;

                if (offset < 0 && offset > closest.offset) {
                    return { offset, element: child };
                }

                return closest;
            },
            { offset: Number.NEGATIVE_INFINITY, element: null },
        ).element;
    };

    const persistOrder = async () => {
        if (!reorderUrl || !csrf) {
            return;
        }

        const items = [];
        board.querySelectorAll('[data-column]').forEach((column) => {
            const statusId = column.dataset.column;
            column.querySelectorAll('[data-task-card]').forEach((card, index) => {
                items.push({
                    task_id: Number(card.dataset.taskId),
                    task_status_id: Number(statusId),
                    position: index + 1,
                });
            });
        });

        try {
            await fetch(reorderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ items }),
            });
        } catch (error) {
            console.error('No se pudo guardar el orden del tablero', error);
        }
    };

    const taskForms = board.querySelectorAll('[data-task-update-form]');
    taskForms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (form.dataset.ajaxFailed === 'true') {
                return;
            }

            event.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn?.classList.add('opacity-60');

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    throw new Error('Respuesta no válida');
                }

                form.classList.add('ring', 'ring-emerald-200');
                setTimeout(() => form.classList.remove('ring', 'ring-emerald-200'), 1200);
            } catch (error) {
                console.error('Fallo al actualizar la tarea', error);
                form.dataset.ajaxFailed = 'true';
                form.submit();
            } finally {
                submitBtn?.classList.remove('opacity-60');
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', initKanbanBoard);
