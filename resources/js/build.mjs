import { build } from "esbuild";
import { readdirSync, readFileSync, writeFileSync } from "node:fs";

const { metafile } = await build({
  entryPoints: ["resources/js/rich-text.js"],
  outfile: "resources/dist/inlay-rich-text.js",
  bundle: true,
  minify: true,
  format: "iife",
  globalName: "InlayRichText",
  target: "es2020",
  legalComments: "none",
  banner: { js: "/* Licences of the bundled code: inlay-rich-text.LICENSES.txt */" },
  metafile: true,
});

const packages = new Set(
  Object.keys(metafile.inputs)
    .map((path) => path.match(/^node_modules\/((?:@[^/]+\/)?[^/]+)\//)?.[1])
    .filter(Boolean),
);

const licences = [...packages].sort().map((name) => {
  const directory = `node_modules/${name}`;
  const { version, license } = JSON.parse(readFileSync(`${directory}/package.json`, "utf8"));
  const file = readdirSync(directory).find((entry) => /^licen[cs]e/i.test(entry));

  return `${name} ${version} (${license})\n\n${file ? readFileSync(`${directory}/${file}`, "utf8").trim() : ""}`;
});

writeFileSync("resources/dist/inlay-rich-text.LICENSES.txt", `${licences.join("\n\n---\n\n")}\n`);
