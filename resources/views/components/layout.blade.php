<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script> 
    <title>Dental Clinic</title>
    @vite('resources/css/app.css')
</head>
<body>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
     
    <main>
        {{$slot}}
    </main>
    
<script>
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-in-out',
    });
</script>


</body>
</html>

