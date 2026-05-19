document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});



    // Hiển thị tất cả các khách sạn ban đầu
    displayHotels(hotels);

    // Tìm kiếm khách sạn
    searchInput.addEventListener('input', function() {
        const searchTerm = searchInput.value.toLowerCase();
        const filteredHotels = hotels.filter(hotel => 
            hotel.name.toLowerCase().includes(searchTerm)
        );
        displayHotels(filteredHotels);
    });


document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.navbar ul li a');
    
    navItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.classList.add('active');
        });

        item.addEventListener('mouseleave', function() {
            this.classList.remove('active');
        });
    });

    const page = window.location.pathname.split('/').pop();


    switch(page) {
        case 'about.php':
            console.log('Đây là trang Giới thiệu');
            break;
        case 'activities.php':
            console.log('Đây là trang Hoạt động');
            break;
        case 'hotels.php':
            console.log('Đây là trang Khách sạn');
            break;
        case 'tours.php':
            console.log('Đây là trang Tour du lịch');
            break;
        case 'contact.php':
            console.log('Đây là trang Liên hệ');
            break;    
        default:
            console.log('Đây là trang không xác định');
            break;
    }
});
