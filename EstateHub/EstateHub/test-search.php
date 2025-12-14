<?php
require_once __DIR__.'/includes/config.php';

echo "<h1>Search Functionality Test</h1>";

// Test 1: Check if database connection works
echo "<h2>1. Database Connection Test</h2>";
try {
    $result = db()->query("SELECT COUNT(*) as count FROM properties");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "✅ Database connected. Properties count: " . $row['count'] . "<br>";
    } else {
        echo "❌ Database query failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 2: Test basic property search
echo "<h2>2. Basic Property Search Test</h2>";
try {
    $stmt = db()->prepare('SELECT id,title,city FROM properties WHERE status=? LIMIT 5');
    $status = 'for_sale';
    $stmt->bind_param('s', $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $properties = $result->fetch_all(MYSQLI_ASSOC);
    
    if (count($properties) > 0) {
        echo "✅ Found " . count($properties) . " properties:<br>";
        foreach ($properties as $prop) {
            echo "- " . $prop['title'] . " in " . $prop['city'] . "<br>";
        }
    } else {
        echo "❌ No properties found<br>";
    }
} catch (Exception $e) {
    echo "❌ Search error: " . $e->getMessage() . "<br>";
}

// Test 3: Test city search
echo "<h2>3. City Search Test</h2>";
try {
    $stmt = db()->prepare('SELECT id,title,city FROM properties WHERE city LIKE ? AND status=?');
    $city = '%Mumbai%';
    $status = 'for_sale';
    $stmt->bind_param('ss', $city, $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $properties = $result->fetch_all(MYSQLI_ASSOC);
    
    if (count($properties) > 0) {
        echo "✅ Found " . count($properties) . " properties in Mumbai:<br>";
        foreach ($properties as $prop) {
            echo "- " . $prop['title'] . "<br>";
        }
    } else {
        echo "❌ No properties found in Mumbai<br>";
    }
} catch (Exception $e) {
    echo "❌ City search error: " . $e->getMessage() . "<br>";
}

// Test 4: Test admin search
echo "<h2>4. Admin Title Search Test</h2>";
try {
    $stmt = db()->prepare('SELECT id,title FROM properties WHERE title LIKE ?');
    $search = '%Villa%';
    $stmt->bind_param('s', $search);
    $stmt->execute();
    $result = $stmt->get_result();
    $properties = $result->fetch_all(MYSQLI_ASSOC);
    
    if (count($properties) > 0) {
        echo "✅ Found " . count($properties) . " properties with 'Villa' in title:<br>";
        foreach ($properties as $prop) {
            echo "- " . $prop['title'] . "<br>";
        }
    } else {
        echo "❌ No properties found with 'Villa' in title<br>";
    }
} catch (Exception $e) {
    echo "❌ Title search error: " . $e->getMessage() . "<br>";
}

echo "<br><a href='index.php'>← Back to Home</a>";
?>