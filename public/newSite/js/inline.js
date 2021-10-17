const prefersDarkScheme = window.matchMedia("(prefers-color-scheme: dark)");
const currentTheme = localStorage.getItem("theme");
const metaThemeColor = document.querySelector("meta[name=theme-color]");
if (currentTheme === null) {
	if (prefersDarkScheme.matches) {
		document.body.classList.toggle("dark");
		metaThemeColor.setAttribute("content", "#202124");
	}
} else {
	if (currentTheme == "dark") {
		document.body.classList.toggle("dark");
		metaThemeColor.setAttribute("content", "#202124");
	  } else {
		document.body.classList.toggle("light");
		metaThemeColor.setAttribute("content", "#243754");
	}
}