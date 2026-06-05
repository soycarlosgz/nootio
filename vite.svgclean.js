const fs = require('fs');
const path = require('path');
const { optimize } = require('svgo');

const iconDir = path.resolve(__dirname, 'public/assets/icons');

let bytes_saved = 0;

// Colors
const green_color = '\x1b[32m';
const reset_color = '\x1b[0m';

for (const file of fs.readdirSync(iconDir)) {

	if (!file.endsWith('.svg')) {
		continue;
	}

	const fullPath = path.join(iconDir, file);

	let svg = fs.readFileSync(fullPath, 'utf8');

	const originalSize = Buffer.byteLength(svg);

	const result = optimize(svg, {
		path: file,
		multipass: true
	});

	svg = result.data;

	// Turns some iterations of fill="#080000 into currentColor
	svg = svg.replaceAll(/fill="#080000"/gi,'fill="currentColor"');
	svg = svg.replaceAll(/fill:rgb\(8,\s*0,\s*0\)/gi,'fill:currentColor');
	svg = svg.replaceAll(/fill:#080000/gi,'fill="currentColor"');

	fs.writeFileSync(fullPath, svg);

	const finalSize = Buffer.byteLength(svg);

	bytes_saved += originalSize - finalSize;

	const print_color = (originalSize !== finalSize) ? green_color : reset_color;
	console.log(`${green_color}✔${print_color} ${file} (${originalSize} → ${finalSize} bytes)${reset_color}`);
}

console.log(`\n${green_color}SVG compression cleanup finished!`);
console.log(` - Saved ${bytes_saved} bytes.${reset_color}`);
