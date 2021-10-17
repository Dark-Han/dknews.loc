//lastfeed mobile main
if (window.innerWidth < 650) {
	size_li = document.querySelectorAll(".lastfeed li").length;
	x=10;
	document.querySelectorAll(".lastfeed li:nth-of-type("+x+") ~ li").forEach((el) => {el.style.display = "none";});
	document.querySelector('.more span').addEventListener('click', lastmore);

	function lastmore() {
		x = (x+10 <= size_li) ? x+10 : size_li;
		if (x>=size_li) {
			document.querySelector('.more span').style.display = "none";
			document.querySelector('.more a').style.display = "block";
		}
		document.querySelectorAll(".lastfeed li").forEach((el) => {el.style.display = "block";});
		document.querySelectorAll(".lastfeed li:nth-of-type("+x+") ~ li").forEach((el) => {el.style.display = "none";});
	}
}
function lasttopTabs() {
	document.querySelectorAll('.feedtabs .tab').forEach((el) => {el.classList.toggle("active")});
	document.querySelectorAll('.lasttop ul').forEach((el) => {el.classList.toggle("hidden")});
	document.querySelector('.more').classList.toggle("hidden");
}
document.querySelectorAll('.feedtabs button').forEach(div => {
	div.addEventListener('click', lasttopTabs);
});
if (document.body.classList.contains("dark")) document.querySelector('.dklogo').setAttribute('data-src', 'images/dk_gazeta_logo_darkmode.svg');
