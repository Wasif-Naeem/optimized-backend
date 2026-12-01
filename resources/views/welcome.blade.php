<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #f4f5f7;
            color: #1f2937;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        h1 {
            font-size: 22px;
            margin: 0 0 16px;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background: #f9fafb;
        }

        th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        td {
            padding: 12px 16px;
            border-bottom: 1px solid #f0f1f3;
            vertical-align: top;
        }

        tbody tr:hover td {
            background: #fafafa;
        }

        .user-cell {
            background: #fcfcfd;
            font-weight: 600;
        }

        .user-cell small {
            display: block;
            font-weight: 400;
            color: #6b7280;
            margin-top: 2px;
        }

        .muted {
            color: #9ca3af;
            font-style: italic;
        }

        /* Pagination (sirf UI) */
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 16px;
            border-top: 1px solid #e5e7eb;
            background: #fff;
        }

        .pagination-info {
            font-size: 13px;
            color: #6b7280;
        }

        .pagination {
            display: flex;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            min-width: 36px;
            padding: 7px 12px;
            text-align: center;
            font-size: 13px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            color: #374151;
            text-decoration: none;
            background: #fff;
        }

        .pagination a:hover {
            background: #f3f4f6;
        }

        .pagination .active span {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        .pagination .disabled span {
            color: #9ca3af;
            background: #f9fafb;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Users & Students</h1>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Student Name</th>
                            <th>Student Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tbody>
                        @foreach($users as $user)
                        @php $count = $user->students->count(); @endphp

                        @forelse($user->students as $student)
                        <tr>
                            @if($loop->first)
                            <td rowspan="{{ $count }}">{{ $users->firstItem() + $loop->parent->index }}</td>
                            <td rowspan="{{ $count }}" class="user-cell">
                                {{ $user->name }}
                                <small>{{ $user->email }}</small>
                            </td>
                            @endif
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->address }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td class="user-cell">
                                {{ $user->name }}
                                <small>{{ $user->email }}</small>
                            </td>
                            <td colspan="4" class="muted">No students found</td>
                        </tr>
                        @endforelse
                        @endforeach
                    </tbody>
                    </tbody>
                </table>
            </div>

            {{-- Pagination UI (abhi sirf design, working nahi) --}}
            <div class="pagination-bar">
    <div class="pagination-info">
        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
    </div>

    {{ $users->onEachSide(1)->links('pagination.custom') }}
</div>
        </div>
    </div>
</body>

</html>