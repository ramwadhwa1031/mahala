/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: { 50:'#FFF1F2', 100:'#FFE4E6', 200:'#FECDD3', 300:'#FDA4AF', 400:'#FB7185', 500:'#C41E3A', 600:'#A5172E', 700:'#861224', 800:'#6B0F1D', 900:'#4C0B15', DEFAULT:'#C41E3A' },
        gold: { 50:'#FFF9F0', 100:'#FFF0DB', 200:'#FFE0B5', 300:'#F5D0A0', 400:'#D4A574', 500:'#C8956C', 600:'#B17E55', 700:'#956740', DEFAULT:'#C8956C' },
        cream: { 50:'#FFFDF9', 100:'#FFFBF5', 200:'#FFF8EE', 300:'#FFF3E0', DEFAULT:'#FFFBF5' },
        navy: { 50:'#F0F4FF', 100:'#E0E8FF', 700:'#1E3A5F', 800:'#162D4D', 900:'#0F1F36', 950:'#0A1628', DEFAULT:'#1B2A4A' },
        royal: { 50:'#F5F3FF', 100:'#EDE9FE', 200:'#DDD6FE', 300:'#C4B5FD', 400:'#A78BFA', 500:'#8B5CF6', 600:'#7C3AED', DEFAULT:'#7C3AED' },
        emerald: { 50:'#ECFDF5', 100:'#D1FAE5', 400:'#34D399', 500:'#10B981', 600:'#059669', DEFAULT:'#10B981' },
        amber: { 50:'#FFFBEB', 100:'#FEF3C7', 400:'#FBBF24', 500:'#F59E0B', DEFAULT:'#F59E0B' },
        rose: { 400:'#FB7185', 500:'#F43F5E', DEFAULT:'#F43F5E' },
      },
      fontFamily: {
        'heading': ['"Playfair Display"', 'Georgia', 'serif'],
        'body': ['"Inter"', 'system-ui', 'sans-serif'],
        'accent': ['"Outfit"', 'sans-serif'],
      },
      animation: {
        'float': 'float 6s ease-in-out infinite',
        'float-delayed': 'float 6s ease-in-out 3s infinite',
        'float-slow': 'float 8s ease-in-out infinite',
        'slide-up': 'slideUp 0.6s ease forwards',
        'marquee': 'marquee 30s linear infinite',
        'spin-slow': 'spin 20s linear infinite',
        'spin-slower': 'spin 40s linear infinite',
        'ping-slow': 'ping 3s cubic-bezier(0, 0, 0.2, 1) infinite',
        'bounce-slow': 'bounce 3s infinite',
        'gradient-x': 'gradientX 6s ease infinite',
        'shimmer': 'shimmer 2s linear infinite',
      },
      keyframes: {
        float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-20px)' } },
        slideUp: { '0%': { opacity: '0', transform: 'translateY(40px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
        marquee: { '0%': { transform: 'translateX(0)' }, '100%': { transform: 'translateX(-50%)' } },
        gradientX: { '0%, 100%': { backgroundPosition: '0% 50%' }, '50%': { backgroundPosition: '100% 50%' } },
        shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
      },
    }
  },
  plugins: [],
}
