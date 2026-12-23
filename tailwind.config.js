/** Tailwind CSS build configuration. */
module.exports = {
	content: ['./*.php', './inc/**/*.php', './assets/js/**/*.js'],
	corePlugins: { preflight: false },
	theme: {
		extend: {
			fontFamily: { sans: ['Vazirmatn', 'Tahoma', 'Arial', 'sans-serif'] },
			colors: {
				hoordad: {
					ink: '#172b3a',
					blue: '#176b87',
					teal: '#2c8791',
					sand: '#f4f6f5',
				},
			},
		},
	},
	plugins: [],
};
