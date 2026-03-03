<?php
// TENANT Management Application
echo '<h1>🏢 Tenant Management System</h1>';
echo '<p>Welcome to the Tenant Management application running in Docker.</p>';
echo '<p>Database: tenant_db</p>';
echo '<p>Access Time: ' . date('Y-m-d H:i:s') . '</p>';

// Test database connection
try {
    $pdo = new PDO('mysql:host=mysql;dbname=tenant_db', 'root', 'rootpassword');
    echo '<p style="color: green;">✅ Database connection successful!</p>';
    
    // Show tenant count
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM tenants');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo '<p>Total Tenants: ' . $result['count'] . '</p>';
    
} catch (PDOException $e) {
    echo '<p style="color: red;">❌ Database connection failed: ' . $e->getMessage() . '</p>';
}

echo '<h2>📁 File Management:</h2>';

// Create new folder form
echo '<form method="post" style="margin-bottom: 20px;">';
echo '<input type="hidden" name="action" value="create_folder">';
echo '<input type="text" name="folder_name" placeholder="Enter folder name" required style="padding: 5px; margin-right: 10px;">';
echo '<input type="submit" value="Create Folder" style="padding: 5px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">';
echo '</form>';

// List existing folders
$uploadsPath = '/var/www/html/uploads/';
if (file_exists($uploadsPath)) {
    $folders = scandir($uploadsPath);
    $folders = array_diff($folders, ['.', '..']);
    
    if (!empty($folders)) {
        echo '<h3>Existing Folders:</h3>';
        echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
        echo '<tr><th style="padding: 10px;">Folder Name</th><th style="padding: 10px;">Actions</th></tr>';
        
        foreach ($folders as $folder) {
            if (is_dir($uploadsPath . $folder)) {
                echo '<tr>';
                echo '<td style="padding: 10px;">📁 ' . htmlspecialchars($folder) . '</td>';
                echo '<td style="padding: 10px;">';
                echo '<form method="post" style="display: inline;">';
                echo '<input type="hidden" name="action" value="delete_folder">';
                echo '<input type="hidden" name="folder_name" value="' . htmlspecialchars($folder) . '">';
                echo '<input type="submit" value="Delete" onclick="return confirm(\'Are you sure you want to delete this folder?\')" style="padding: 3px 10px; background-color: #dc3545; color: white; border: none; cursor: pointer;">';
                echo '</form>';
                echo '</td>';
                echo '</tr>';
            }
        }
        echo '</table>';
    } else {
        echo '<p>No folders created yet.</p>';
    }
} else {
    echo '<p>Uploads directory not found. It will be created when you create your first folder.</p>';
}

echo '<h2>Available Applications:</h2>';
echo '<ul>';
echo '<li><a href="http://localhost/">BAGOPS</a></li>';
echo '<li><a href="http://localhost:8082/">Maruba</a></li>';
echo '<li><a href="http://localhost:8083/">Belanja</a></li>';
echo '<li><a href="http://localhost:8084/">Dashboard</a></li>';
echo '<li><a href="http://localhost:8085/">Komputer</a></li>';
echo '<li><a href="http://localhost:8086/">Tenant</a> (Current)</li>';
echo '<li><a href="http://localhost:8080/">phpMyAdmin</a></li>';
echo '</ul>';

echo '<h2>🏢 Tenant Features:</h2>';
echo '<ul>';
echo '<li>✅ Multi-tenant management</li>';
echo '<li>✅ User management per tenant</li>';
echo '<li>✅ Tenant-specific settings</li>';
echo '<li>✅ Database isolation</li>';
echo '<li>✅ Domain management</li>';
echo '</ul>';
?>