<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Form Submission Result</title>
    
    <p class="text-gray-700 mb-4">
      <span class="font-semibold">Name:</span> 
      <span class="text-black, font-bold"><?= htmlspecialchars($Name) ?></span>
    </p>
    
    <p class="text-gray-700">
      <span class="font-semibold">Email:</span> 
      <span class="text-black, font-bold"><?= htmlspecialchars($Email) ?></span>
    </p>

    <p class="text-gray-700">
      <span class="font-semibold">Date of Visit:</span> 
      <span class="text-black, font-bold"><?= htmlspecialchars($Date_Visit) ?></span>
    </p>

    <p class="text-gray-700">
      <span class="font-semibold">Ticket Type:</span> 
      <span class="text-black, font-bold"><?= htmlspecialchars($Ticket_Type) ?></span>
    </p>

  </div>

</body>
</html>