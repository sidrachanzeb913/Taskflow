document.addEventListener('DOMContentLoaded', () => {
  // Populate Edit Project Modal dynamically
  const editModal = document.getElementById('editProjectModal');
  if (editModal) {
    editModal.addEventListener('show.bs.modal', (event) => {
      const btn = event.relatedTarget;
      if (!btn) return;
      const id = btn.getAttribute('data-project-id');
      document.getElementById('editProjectForm').action = `/projects/${id}`;
      document.getElementById('editProjectName').value = btn.getAttribute('data-project-name') || '';
      document.getElementById('editProjectDescription').value = btn.getAttribute('data-project-description') || '';
      document.getElementById('editProjectStatus').value = btn.getAttribute('data-project-status') || 'in_progress';
      document.getElementById('editProjectPriority').value = btn.getAttribute('data-project-priority') || 'medium';
      document.getElementById('editProjectDue').value = btn.getAttribute('data-project-due') || '';
    });
  }

  // Kanban HTML5 Drag & Drop with Laravel PATCH /tasks/{id}/move
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  let draggedCard = null;

  document.querySelectorAll('.tf-task-card').forEach((card) => {
    card.addEventListener('dragstart', () => {
      draggedCard = card;
      card.style.opacity = '0.5';
    });

    card.addEventListener('dragend', () => {
      card.style.opacity = '1';
      draggedCard = null;
      document.querySelectorAll('.tf-kanban-col').forEach((c) => c.classList.remove('tf-drop-active'));
    });
  });

  document.querySelectorAll('.tf-kanban-col').forEach((col) => {
    col.addEventListener('dragover', (e) => {
      e.preventDefault();
      col.classList.add('tf-drop-active');
    });

    col.addEventListener('dragleave', () => {
      col.classList.remove('tf-drop-active');
    });

    col.addEventListener('drop', async (e) => {
      e.preventDefault();
      col.classList.remove('tf-drop-active');
      if (!draggedCard) return;

      const taskId = draggedCard.getAttribute('data-task-id');
      const targetStatus = col.getAttribute('data-kanban-column');
      const dropzone = col.querySelector('.tf-kanban-dropzone');
      if (!taskId || !targetStatus || !dropzone) return;

      dropzone.appendChild(draggedCard);

      try {
        await fetch(`/tasks/${taskId}/move`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken || '',
            Accept: 'application/json',
          },
          body: JSON.stringify({ status: targetStatus }),
        });
      } catch (err) {
        console.error('Failed to persist Kanban column move:', err);
      }
    });
  });
});
