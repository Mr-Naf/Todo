<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>To-Do Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f5f7fa;
            min-height: 100vh;
            padding: 30px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2c3e50;
        }

        .main-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1rem;
            color: #7f8c8d;
        }

        .header i {
            color: #3498db;
            margin-right: 10px;
        }

        .card-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .add-section {
            background: #3498db;
            padding: 30px;
            color: white;
        }

        .add-section h3 {
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .form-group {
            display: flex;
            gap: 10px;
        }

        .form-group input {
            flex: 1;
            border: none;
            border-radius: 6px;
            padding: 12px 15px;
            font-size: 1rem;
            color: #2c3e50;
        }

        .form-group input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .form-group input::placeholder {
            color: #95a5a6;
        }

        .btn-add {
            background: white;
            color: #3498db;
            border: none;
            border-radius: 6px;
            padding: 12px 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #ecf0f1;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-add:active {
            transform: translateY(0);
        }

        .task-count {
            background: #ecf0f1;
            padding: 15px 30px;
            border-bottom: 1px solid #bdc3c7;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .count-badge {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .count-text {
            font-size: 1rem;
            color: #2c3e50;
            font-weight: 500;
        }

        .table-section {
            padding: 30px;
            min-height: 300px;
        }

        .table {
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .table thead {
            background: #34495e;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            border-bottom: 1px solid #ecf0f1;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #2c3e50;
        }

        .task-title {
            font-weight: 500;
            color: #2c3e50;
            font-size: 1rem;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .status-pending {
            background-color: #fff4e6;
            color: #e67e22;
        }

        .status-completed {
            background-color: #e8f8f5;
            color: #27ae60;
        }

        .completed-text {
            text-decoration: line-through;
            opacity: 0.6;
            color: #7f8c8d;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.85rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: white;
        }

        .btn-toggle {
            background: #27ae60;
        }

        .btn-toggle:hover {
            background: #229954;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(39, 174, 96, 0.2);
        }

        .btn-edit {
            background: #3498db;
        }

        .btn-edit:hover {
            background: #2980b9;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);
        }

        .btn-delete {
            background: #e74c3c;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);
        }

        .btn-sm:active {
            transform: translateY(0);
        }

        .empty-state {
            text-align: center;
            padding: 80px 30px;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #bdc3c7;
        }

        .empty-state h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease-in;
        }

        .alert-success {
            background: #d5f4e6;
            color: #27ae60;
            border-left: 4px solid #27ae60;
        }

        .alert-danger {
            background: #fadbd8;
            color: #c0392b;
            border-left: 4px solid #e74c3c;
        }

        .alert-info {
            background: #d6eaf8;
            color: #2980b9;
            border-left: 4px solid #3498db;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .date-text {
            font-size: 0.85rem;
            color: #7f8c8d;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8rem;
            }

            .form-group {
                flex-direction: column;
            }

            .btn-add {
                width: 100%;
            }

            .table-section {
                padding: 15px;
            }

            .table thead th,
            .table tbody td {
                padding: 10px;
                font-size: 0.9rem;
            }

            .action-buttons {
                gap: 5px;
            }

            .btn-sm {
                padding: 6px 10px;
                font-size: 0.8rem;
            }

            .task-count {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        .modal-edit {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 50px;
        }

        .modal-edit.show {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content-edit {
            background-color: white;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-header-edit {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .modal-footer-edit {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-modal-save {
            flex: 1;
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-save:hover {
            background: #2980b9;
            transform: translateY(-1px);
        }

        .btn-modal-cancel {
            flex: 1;
            background: #ecf0f1;
            color: #2c3e50;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-cancel:hover {
            background: #bdc3c7;
        }

        .form-group-modal {
            margin-bottom: 15px;
        }

        .form-group-modal label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group-modal input {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #ecf0f1;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group-modal input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
    </style>
</head>

<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <h1><i class="bi bi-check2-square"></i> To-Do List</h1>
            <p>Manage your tasks efficiently</p>
        </div>

        <!-- Alert Messages -->
        <div id="alerts-container"></div>

        <!-- Card Container -->
        <div class="card-container">
            <!-- Add Task Section -->
            <div class="add-section">
                <h3><i class="bi bi-plus-circle"></i> Add New Task</h3>
                <form id="add-form" class="form-group">
                    <input type="text" name="title" id="task-input" class="form-control"
                        placeholder="Enter your new task..." required maxlength="255">
                    <button type="submit" class="btn-add">
                        <i class="bi bi-plus-lg"></i> Add Task
                    </button>
                </form>
            </div>

            <!-- Task Count -->
            <div class="task-count">
                <div class="count-text">
                    <i class="bi bi-list-check"></i>
                    <strong id="total-count">0</strong>
                    <span id="total-label">Tasks</span>
                </div>
                <div>
                    <span class="count-badge" title="Pending Tasks">
                        <i class="bi bi-hourglass-split"></i>
                        <span id="pending-count">0</span> Pending
                    </span>
                    <span class="count-badge" style="margin-left: 10px;" title="Completed Tasks">
                        <i class="bi bi-check-circle"></i>
                        <span id="completed-count">0</span> Done
                    </span>
                </div>
            </div>

            <!-- Tasks Table -->
            <div class="table-section">
                <div id="tasks-container">
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 50%;">Task Title</th>
                                    <th style="width: 15%;">Status</th>
                                    <th style="width: 20%;">Date</th>
                                    <th style="width: 15%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="todos-tbody">
                                @foreach ($todos as $todo)
                                    <tr id="todo-{{ $todo->id }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="task-title {{ $todo->status ? 'completed-text' : '' }}">
                                                {{ $todo->title }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($todo->status)
                                                <span class="status-badge status-completed">
                                                    <i class="bi bi-check-circle"></i> Completed
                                                </span>
                                            @else
                                                <span class="status-badge status-pending">
                                                    <i class="bi bi-hourglass-split"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="date-text">
                                                {{ $todo->created_at->format('M d, Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="btn-sm btn-toggle" onclick="toggleTask({{ $todo->id }})" title="Toggle Status">
                                                    <i class="bi bi-check-square"></i>
                                                </button>
                                                <button type="button" class="btn-sm btn-edit" onclick="openEditModal({{ $todo->id }}, '{{ addslashes($todo->title) }}')" title="Edit">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button type="button" class="btn-sm btn-delete" onclick="deleteTask({{ $todo->id }})" title="Delete">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="edit-modal" class="modal-edit">
        <div class="modal-content-edit">
            <div class="modal-header-edit">
                <i class="bi bi-pencil-square"></i> Edit Task
            </div>
            <form id="edit-form">
                <div class="form-group-modal">
                    <label for="edit-title">Task Title</label>
                    <input type="text" id="edit-title" name="title" required maxlength="255" placeholder="Enter task title">
                </div>
                <input type="hidden" id="edit-id">
                <div class="modal-footer-edit">
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-check-lg"></i> Save
                    </button>
                    <button type="button" class="btn-modal-cancel" onclick="closeEditModal()">
                        <i class="bi bi-x-lg"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

        // Show SweetAlert notification
        function showAlert(message, type = 'success') {
            const iconMap = {
                'success': 'success',
                'danger': 'error',
                'error': 'error',
                'warning': 'warning',
                'info': 'info'
            };

            Swal.fire({
                icon: iconMap[type] || 'success',
                title: type === 'success' ? 'Success!' : 'Oops!',
                text: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
        }

        // Update task counts
        function updateCounts() {
            const total = $('#todos-tbody tr').length;
            const pending = $('tr[data-status="0"]').length;
            const completed = $('tr[data-status="1"]').length;

            $('#total-count').text(total);
            $('#pending-count').text(pending);
            $('#completed-count').text(completed);
            $('#total-label').text(total === 1 ? 'Task' : 'Tasks');
        }

        // Add Task
        $('#add-form').on('submit', function(e) {
            e.preventDefault();
            const title = $('#task-input').val().trim();

            if (!title) {
                showAlert('Please enter a task title', 'danger');
                return;
            }

            $.ajax({
                url: '{{ route("todos.store") }}',
                type: 'POST',
                contentType: 'application/json',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                data: JSON.stringify({ title: title }),
                success: function(response) {
                    if (response.success) {
                        const todo = response.todo;
                        const row = `
                            <tr id="todo-${todo.id}" data-status="${todo.status}">
                                <td>${$('#todos-tbody tr').length + 1}</td>
                                <td><span class="task-title">${escapeHtml(todo.title)}</span></td>
                                <td>
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                </td>
                                <td><span class="date-text">${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn-sm btn-toggle" onclick="toggleTask(${todo.id})">
                                            <i class="bi bi-check-square"></i>
                                        </button>
                                        <button type="button" class="btn-sm btn-edit" onclick="openEditModal(${todo.id}, '${escapeHtml(todo.title)}')">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button type="button" class="btn-sm btn-delete" onclick="deleteTask(${todo.id})">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        $('#todos-tbody').prepend(row);
                        $('#task-input').val('');
                        updateCounts();
                        showAlert(response.message, 'success');
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Error adding task';
                    showAlert(message, 'danger');
                }
            });
        });

        // Toggle Task Status
        function toggleTask(id) {
            $.ajax({
                url: `/toggle/${id}`,
                type: 'PATCH',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                success: function(response) {
                    if (response.success) {
                        const row = $(`#todo-${id}`);
                        const statusCell = row.find('.status-badge');
                        const titleSpan = row.find('.task-title');

                        row.attr('data-status', response.status);

                        if (response.status == 1) {
                            titleSpan.addClass('completed-text');
                            statusCell.html('<i class="bi bi-check-circle"></i> Completed').removeClass('status-pending').addClass('status-completed');
                        } else {
                            titleSpan.removeClass('completed-text');
                            statusCell.html('<i class="bi bi-hourglass-split"></i> Pending').removeClass('status-completed').addClass('status-pending');
                        }

                        updateCounts();
                        showAlert(response.message, 'success');
                    }
                },
                error: function() {
                    showAlert('Error updating task status', 'danger');
                }
            });
        }

        // Open Edit Modal
        function openEditModal(id, title) {
            $('#edit-id').val(id);
            $('#edit-title').val(title);
            $('#edit-modal').addClass('show');
            $('#edit-title').focus();
        }

        // Close Edit Modal
        function closeEditModal() {
            $('#edit-modal').removeClass('show');
            $('#edit-form')[0].reset();
        }

        // Edit Task
        $('#edit-form').on('submit', function(e) {
            e.preventDefault();
            const id = $('#edit-id').val();
            const title = $('#edit-title').val().trim();

            if (!title) {
                showAlert('Please enter a task title', 'danger');
                return;
            }

            $.ajax({
                url: `/update/${id}`,
                type: 'POST',
                contentType: 'application/json',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                data: JSON.stringify({ title: title }),
                success: function(response) {
                    if (response.success) {
                        const row = $(`#todo-${id}`);
                        row.find('.task-title').text(response.todo.title);
                        closeEditModal();
                        showAlert(response.message, 'success');
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Error updating task';
                    showAlert(message, 'danger');
                }
            });
        });

        // Delete Task
        function deleteTask(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This task will be permanently deleted and you cannot undo this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: '<i class="bi bi-trash"></i> Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/delete/${id}`,
                        type: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                        success: function(response) {
                            if (response.success) {
                                $(`#todo-${id}`).fadeOut(300, function() {
                                    $(this).remove();
                                    updateCounts();
                                    showAlert(response.message, 'success');
                                });
                            }
                        },
                        error: function() {
                            showAlert('Error deleting task', 'danger');
                        }
                    });
                }
            })
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Close modal when clicking outside
        $(document).click(function(event) {
            const modal = $('#edit-modal');
            if (event.target === modal[0]) {
                closeEditModal();
            }
        });

        // Initialize counts
        $(document).ready(function() {
            @foreach ($todos as $todo)
                $(`#todo-{{ $todo->id }}`).attr('data-status', '{{ $todo->status }}');
            @endforeach
            updateCounts();
        });
    </script>
</body>

</html>
