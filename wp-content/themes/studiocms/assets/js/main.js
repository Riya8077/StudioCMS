document.addEventListener("DOMContentLoaded", () => {
    const filters = document.querySelectorAll(".project-filter");
    const grid = document.querySelector("#projects-grid");

    if (!filters.length || !grid) {
        return;
    }

    filters.forEach((filter) => {
        filter.addEventListener("click", async () => {
            const projectType = filter.dataset.projectType;

            filters.forEach((button) => {
                button.classList.remove("is-active");
            });

            filter.classList.add("is-active");

            await loadProjects(projectType, grid);
        });
    });
});

async function loadProjects(type, grid) {
    try {
        grid.classList.add("is-loading");

        const url = new URL(studioCMS.restUrl);

        if (type && type !== "all") {
            url.searchParams.set("type", type);
        }

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error("Unable to load projects.");
        }

        const data = await response.json();

        renderProjects(data.projects, grid);
    } catch (error) {
        console.error(error);

        grid.innerHTML = `
            <p class="projects-message">
                Projects could not be loaded. Please try again.
            </p>
        `;
    } finally {
        grid.classList.remove("is-loading");
    }
}
function renderProjects(projects, grid) {
    if (!projects.length) {
        grid.innerHTML = `
            <p class="projects-message">
                No projects found.
            </p>
        `;

        return;
    }

    grid.innerHTML = projects
        .map((project) => {
            const type = project.type
                ? escapeHtml(project.type.name)
                : "";

            const year = project.year
                ? escapeHtml(project.year)
                : "";

            const location = project.location
                ? `<p class="project-card__location">
                    ${escapeHtml(project.location)}
                   </p>`
                : "";

            const image = project.image
                ? `
                    <img
                        class="project-card__image"
                        src="${escapeAttribute(project.image)}"
                        alt="${escapeAttribute(project.title)}"
                        loading="lazy"
                    >
                  `
                : "";

            return `
                <article class="project-card">

                    <a
                        class="project-card__image-link"
                        href="${escapeAttribute(project.permalink)}"
                    >
                        ${image}
                    </a>

                    <div class="project-card__content">

                        <div class="project-card__meta">
                            <span>${type}</span>
                            <span>${year}</span>
                        </div>

                        <h2 class="project-card__title">
                            <a href="${escapeAttribute(project.permalink)}">
                                ${escapeHtml(project.title)}
                            </a>
                        </h2>

                        ${location}

                    </div>

                </article>
            `;
        })
        .join("");
}
function escapeHtml(value = "") {
    const element = document.createElement("div");
    element.textContent = String(value);

    return element.innerHTML;
}

function escapeAttribute(value = "") {
    return escapeHtml(value)
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}