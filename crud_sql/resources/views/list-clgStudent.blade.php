<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .container {
            width: 90%;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
            cursor: pointer;
        }

        .delete {
            background-color: #e74c3c;
            border: none;
            padding: 6px 12px;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .delete:hover {
            background-color: #c0392b;
        }

        .search-list {
            list-style: none;
            padding: 0;
            max-width: 400px;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }

        .search-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: #f9f9f9;
        }

        .search-item input[type="text"] {
            flex: 1;
            padding: 8px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .search-item button {
            padding: 8px 12px;
            background-color: #007bff;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-item button:hover {
            background-color: #0056b3;
        }

        .w-5.h-5 {
            width: 20px;
            height: 20px;
            display: inline-block;
            fill: #007bff;
            transition: transform 0.2s, fill 0.2s;
            vertical-align: middle;
            cursor: pointer;
        }

        .w-5.h-5:hover {
            transform: scale(1.2);
            fill: #0056b3;
        }
    </style>
</head>

<body>

    <div>
        <h1>List of College Student</h1>
    </div>

    <ul class="search-list">
        <li class="search-item">
            <form action="search" method="get" style="display: flex; width: 100%;">
                <input type="text" placeholder="Search with name" name="search" value={{ @$search }}>
                <button type="submit">Search</button>
            </form>
        </li>
    </ul>

    <div class="container">
        <table>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone No</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th colspan="2">Operation</th>
            </tr>
            @foreach ($clgStudent as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->created_at }}</td>
                    <td>{{ $user->updated_at }}</td>
                    <td><a class="delete" href="{{ 'delete/' . $user->id }}">Delete</a></td>
                    <td><a class="delete" href="{{ 'edit/' . $user->id }}">Edit</a></td>
                </tr>
            @endforeach
        </table>
        {{ $clgStudent->links() }}
    </div>
   

</body>

</html>