const themes = [
    { background: "#1A1A2E", color: "#FFFFFF", primaryColor: "#0F3460" },
    { background: "#461220", color: "#FFFFFF", primaryColor: "#E94560" },
    { background: "#192A51", color: "#FFFFFF", primaryColor: "#967AA1" },
    { background: "#F7B267", color: "#000000", primaryColor: "#F4845F" },
    { background: "#F25F5C", color: "#000000", primaryColor: "#642B36" },
    { background: "#231F20", color: "#FFFFFF", primaryColor: "#BB4430" }
];

const setTheme = (theme) => {
    const root = document.documentElement;
    root.style.setProperty("--background", theme.background);
    root.style.setProperty("--color", theme.color);
    root.style.setProperty("--primary-color", theme.primaryColor);
    localStorage.setItem("selected-theme", JSON.stringify(theme));
};

const displayThemeButtons = () => {
    const btnContainer = document.querySelector(".theme-btn-container");
    if (!btnContainer) return;

    themes.forEach((theme) => {
        const div = document.createElement("div");
        div.style.cssText = `
            background: ${theme.primaryColor};
            width: 25px;
            height: 25px;
            border-radius: 50%;
            margin: 5px;
            cursor: pointer;
            border: 2px solid rgba(255,255,255,0.3);
            transition: 0.3s;
        `;

        div.addEventListener("click", () => setTheme(theme));
        div.addEventListener("mouseover", () => div.style.transform = "scale(1.2)");
        div.addEventListener("mouseout", () => div.style.transform = "scale(1)");

        btnContainer.appendChild(div);
    });

    const savedTheme = localStorage.getItem("selected-theme");
    if (savedTheme) {
        setTheme(JSON.parse(savedTheme));
    }
};

displayThemeButtons();