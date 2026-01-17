<!DOCTYPE html>
<html>
<head>
    <title>Test Delete Button</title>
    <script>
        function testDelete(sessionId, sessionName) {
            alert('Delete function called! Session ID: ' + sessionId + ', Name: ' + sessionName);
            if (confirm('Are you sure you want to delete "' + sessionName + '"?')) {
                alert('User confirmed deletion');
                // Create form and submit
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = 'delete_session.php';
                
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'session_id';
                input.value = sessionId;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</head>
<body>
    <h1>Test Delete Button</h1>
    
    <table border="1">
        <tr>
            <th>Session Name</th>
            <th>Actions</th>
        </tr>
        <tr>
            <td>Test Session 1</td>
            <td>
                <button onclick="testDelete(1, 'Test Session 1')" style="background-color: red; color: white; padding: 5px;">
                    Delete
                </button>
            </td>
        </tr>
        <tr>
            <td>Test Session 2</td>
            <td>
                <button onclick="testDelete(2, 'Test Session 2')" style="background-color: red; color: white; padding: 5px;">
                    Delete
                </button>
            </td>
        </tr>
    </table>
</body>
</html>
