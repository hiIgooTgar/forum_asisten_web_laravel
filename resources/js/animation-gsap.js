import gsap from "gsap";
import SplitType from "split-type";

document.addEventListener("DOMContentLoaded", () => {
  const container = document.body;
  const targetElement = container.querySelector(".headline-animate-gsap");
  const brandChars = [];
  const regularChars = [];

  if (targetElement) {
    const split = new SplitType(targetElement, { types: "chars, words" });

    if (split.chars) {
      split.chars.forEach((char) => {
        char.classList.remove("text-transparent", "bg-clip-text");
        if (char.closest("span")) {
          char.classList.add(
            "bg-gradient-to-r",
            "from-[#884BDF]",
            "to-[#5b22b0]",
            "bg-clip-text",
            "text-transparent",
            "inline-block",
          );
          brandChars.push(char);
        } else {
          char.style.color = "#0B0521";
          char.classList.add("inline-block");
          regularChars.push(char);
        }
      });
    }
  }

  const tl = gsap.timeline({ defaults: { ease: "power3.out" } });
  if (container.querySelector(".left-content-gsap")) {
    tl.from(".left-content-gsap", {
      x: -40,
      opacity: 0,
      duration: 1,
    });
  }

  if (regularChars.length > 0) {
    tl.from(
      regularChars,
      {
        y: 20,
        opacity: 0,
        duration: 0.5,
        stagger: 0.02,
        ease: "power2.out",
      },
      "-=0.6",
    );
  }

  if (brandChars.length > 0) {
    tl.from(
      brandChars,
      {
        duration: 0.6,
        opacity: 0,
        scale: 0.5,
        y: 30,
        rotationX: 90,
        transformOrigin: "50% 50%",
        ease: "back.out(1.5)",
        stagger: 0.04,
      },
      "-=0.3",
    );
  }

  if (container.querySelector(".image-reveal-gsap")) {
    tl.from(
      ".image-reveal-gsap",
      {
        scale: 1.1,
        filter: "blur(8px)",
        opacity: 0,
        duration: 0.8,
      },
      "-=0.4",
    );
  }

  const fadeUpElements = container.querySelectorAll(".fade-up-gsap");
  if (fadeUpElements.length > 0) {
    tl.from(
      fadeUpElements,
      {
        y: 15,
        opacity: 0,
        duration: 0.4,
        stagger: 0.08,
        ease: "power2.out",
      },
      "-=0.3",
    );
  }

  const secondFadeUp = container.querySelectorAll(".second-fade-up-gsap");
  if (secondFadeUp.length > 0) {
    tl.from(
      secondFadeUp,
      {
        y: 15,
        opacity: 0,
        duration: 0.5,
        stagger: 0.08,
      },
      "-=0.2",
    );
  }

  const staggerLinks = container.querySelectorAll(".stagger-links-gsap");
  if (staggerLinks.length > 0) {
    tl.from(
      staggerLinks,
      {
        x: 15,
        opacity: 0,
        duration: 0.4,
        stagger: 0.08,
      },
      "-=0.2",
    );
  }
});
