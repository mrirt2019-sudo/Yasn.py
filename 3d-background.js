// خلفية ثلاثية الأبعاد
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('bgCanvas');
    const ctx = canvas.getContext('2d');
    
    // ضبط حجم الكانفاس
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
    
    // جسيمات ثلاثية الأبعاد
    class Particle3D {
        constructor() {
            this.reset();
            this.z = Math.random() * 1000;
        }
        
        reset() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.z = Math.random() * 1000;
            this.size = Math.random() * 2 + 1;
            this.speedZ = Math.random() * 0.5 + 0.1;
            this.color = `rgba(${Math.floor(Math.random() * 100 + 155)}, ${Math.floor(Math.random() * 100 + 155)}, 255, 0.8)`;
        }
        
        update() {
            this.z -= this.speedZ;
            
            if (this.z <= 0) {
                this.reset();
                this.z = 1000;
            }
        }
        
        draw() {
            const perspective = 800;
            const scale = perspective / (perspective + this.z);
            const x2d = (this.x - canvas.width / 2) * scale + canvas.width / 2;
            const y2d = (this.y - canvas.height / 2) * scale + canvas.height / 2;
            
            ctx.beginPath();
            ctx.fillStyle = this.color;
            ctx.arc(x2d, y2d, this.size * scale, 0, Math.PI * 2);
            ctx.fill();
            
            // رسم خطوط بين الجسيمات القريبة
            for (let particle of particles) {
                if (particle !== this) {
                    const dx = this.x - particle.x;
                    const dy = this.y - particle.y;
                    const dz = this.z - particle.z;
                    const distance = Math.sqrt(dx * dx + dy * dy + dz * dz);
                    
                    if (distance < 100) {
                        const scale1 = perspective / (perspective + this.z);
                        const scale2 = perspective / (perspective + particle.z);
                        const x1 = (this.x - canvas.width / 2) * scale1 + canvas.width / 2;
                        const y1 = (this.y - canvas.height / 2) * scale1 + canvas.height / 2;
                        const x2 = (particle.x - canvas.width / 2) * scale2 + canvas.width / 2;
                        const y2 = (particle.y - canvas.height / 2) * scale2 + canvas.height / 2;
                        
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(48, 105, 152, ${0.2 * (1 - distance / 100)})`;
                        ctx.lineWidth = 0.5;
                        ctx.moveTo(x1, y1);
                        ctx.lineTo(x2, y2);
                        ctx.stroke();
                    }
                }
            }
        }
    }
    
    // إنشاء الجسيمات
    const particles = [];
    const particleCount = 100;
    
    for (let i = 0; i < particleCount; i++) {
        particles.push(new Particle3D());
    }
    
    // دورة الرسوم المتحركة
    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // رسم تدرج خلفية
        const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
        gradient.addColorStop(0, 'rgba(10, 25, 41, 0.1)');
        gradient.addColorStop(1, 'rgba(26, 58, 95, 0.1)');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // تحديث ورسم الجسيمات
        particles.forEach(particle => {
            particle.update();
            particle.draw();
        });
        
        requestAnimationFrame(animate);
    }
    
    animate();
});