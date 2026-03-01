// صفحات کے درمیان نیویگیشن کو بہتر بنانا
// File: assets/js/scripts.js

document.addEventListener('DOMContentLoaded', () => {
    console.log("Fatwa Guide Project Loaded Successfully.");

    // اگر آپ چاہیں کہ سرچ کرنے پر خودکار میسج آئے (Typeahead/Alert feature)
    const searchInput = document.querySelector('input[placeholder*="تلاش"]');
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault(); // Prevent form submission if it's in a form
                alert('آپ کا مطلوبہ مسئلہ ڈیٹا بیس میں تلاش کیا جا رہا ہے...');
            }
        });
    }
});
