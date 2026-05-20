// 実績一覧 (Splide.js)
const splides = document.querySelectorAll(".splide");

const options = {
  mediaQuery: "min",
  autoWidth: true,
  gap: "clamp(0px, calc((100vw - 1500px) * (40 / 420)), 40px)",
  type: "loop",
  arrows: false,
  drag: "free",
  flickPower: 300,
  pagination: false,

  autoScroll: {
    speed: 0.2,
    pauseOnHover: false,
    pauseOnFocus: false,
  },
};

splides.forEach((element, index) => {
  const yScrollSpeed = 0.2 + 0.01 * index;

  const updateOptions = {
    ...options,
    autoScroll: {
      ...options.autoScroll,
      // スクロールスピードのみ上書き
      speed: yScrollSpeed,
    },
  };

  if (index === 0) {
    new Splide(element, updateOptions).mount(window.splide.Extensions);
  } else {
    setTimeout(() => {
      new Splide(element, updateOptions).mount(window.splide.Extensions);
    }, index * 100);
  }
});

// -------------------------------inview（フェードインなどのアニメーション）--------------------------------------
// intersectAction.js　領域に入ったら animate.cssを付与
// 効果の割り当て表（優先順位は上から）
const effectMap = [
  ["is_inview01", "animate__fadeIn"],
  ["is_inview02", "animate__fadeInUp"],
  ["is_inview03", "animate__fadeInLeft"],
  ["is_inview04", "animate__fadeInRight"],
  ["is_inview05", "animate__bounceIn"],
];

// いま要素に付いている animate.css の効果名（animate__xxx）を取得
function currentEffect($el) {
  const list = ($el.attr("class") || "").match(/(^|\s)animate__\S+/g) || [];
  return list.map((s) => s.trim()).find((c) => c !== "animate__animated") || null;
}

// 指定クラスに応じて効果を解決（最初に一致したものを採用）
function resolveEffect($el) {
  for (const [flag, fx] of effectMap) {
    if ($el.hasClass(flag)) return fx;
  }
  return null; // デフォルト: ベースのみ
}

// 既存の animate__系を外して、目的の効果を付与
function applyAnimateExact($el, effect) {
  $el.removeClass(function (_i, cls) {
    return ((cls && cls.match(/(^|\s)animate__\S+/g)) || []).join(" ");
  });
  $el.addClass(`animate__animated${effect ? " " + effect : ""} is_show`);
  $el.data("appliedEffect", effect || "");
}

// まとめて1本のObserverにする（重複監視/競合をなくす）
// 【修正版】第3引数に observer を追加で受け取るようにします
intersectAction($(".is_inview, .is_inview01, .is_inview02, .is_inview03, .is_inview04, .is_inview05"), function ($el, ok, observer) {
  if (!ok) return;

  const desired = resolveEffect($el); // 付けたい効果
  const applied = $el.data("appliedEffect"); // 前回適用した効果（データ属性で追跡）
  const current = currentEffect($el); // いま付いている効果

  // まだ表示していない or 付いている効果と希望が違う場合はつけ直す
  if (!$el.hasClass("is_show") || current !== desired || applied !== desired) {
    applyAnimateExact($el, desired);

    // --------------------------------------------------
    // ★追加：アニメーションが発動したら、この要素の監視を解除する！
    // これによりスクロール中の余計なJSの連続発火を防ぎ、ガクつきを止めます。
    // --------------------------------------------------
    if (observer && observer.unobserve) {
      observer.unobserve($el[0]); // jQueryオブジェクトから元のDOM要素を取り出して監視解除
    }
  }
});
