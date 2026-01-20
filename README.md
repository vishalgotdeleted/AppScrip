# Appscrip Homepage – WordPress Custom Theme

This repository contains a custom WordPress theme created as part of the Appscrip WordPress Developer assignment.

The goal of the task was to recreate the Appscrip homepage using a fully custom theme, without using any page builders or prebuilt themes, while keeping the code clean, responsive, and performance-friendly.

---

## Project Setup

1. Install WordPress locally (LocalWP was used for development)
2. Copy the theme folder `appscrip-custom` into:
   `wp-content/themes/`
3. Activate **Appscrip Custom Theme** from the WordPress admin panel
4. Create a page named **Home**
5. Set the Home page as the static homepage  
   (Settings → Reading → Static Page)
6. Create a navigation menu and assign it to **Primary Menu**

---

## Approach & Decisions

- Built a custom theme from scratch to understand and control the full structure
- Avoided page builders and third-party themes as per the assignment instructions
- Used simple, semantic HTML for layout
- Kept CSS modular and readable
- Used vanilla JavaScript only for basic interactions (mobile menu)

---

## Performance Considerations

- No external libraries or frameworks
- Minimal CSS and JavaScript files
- JavaScript is loaded in the footer
- Clean markup to avoid unnecessary DOM elements
- Responsive layout handled using CSS Grid and media queries

---

## Tools & Technologies Used

- WordPress
- PHP
- HTML5
- CSS3
- Vanilla JavaScript

---

## Notes

This project focuses on structure, performance, and WordPress best practices rather than being a pixel-perfect clone of the original site. 
The goal was to demonstrate clean theme development and an understanding of WordPress fundamentals.
