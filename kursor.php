
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="kursor.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
</body>
</html>







<script>
    const coords = {x:0, y:0};
    const circles = document.querySelectorAll(".circle");

    circles.forEach(function(circle) {
        circle.x=0;
        circle.y=0;
    });
    window.addEventListener("mousemove", function(e) {
        
        coords.x=e.pageX;
        coords.y=e.pageY;
    });
             function animateCircles() {
        let x = coords.x;
        let y = coords.y;
        circles.forEach(function(circle, index)
        {
            circle.style.left = x - 12 + "px";
            circle.style.top = y - 12 + "px";
            circle.style.scale = (10 - index) / 10;
            circle.x = x;
            circle.y = y;

            const nextCircle = circles[index + 1] || circles[0];
            x += (nextCircle.x - x) * 0.3;
            y += (nextCircle.y - y) * 0.3;
        });
        requestAnimationFrame(animateCircles);
    }

    animateCircles();
</script>

