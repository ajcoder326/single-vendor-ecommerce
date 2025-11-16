// Webpack configuration for Product Video Plugin assets
// This file defines how to compile and optimize plugin assets

module.exports = {
  mode: 'production',
  entry: {
    'product-video': './resources/js/product-video.js',
  },
  output: {
    path: __dirname + '/public/js',
    filename: '[name].bundle.js',
  },
  module: {
    rules: [
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: ['@babel/preset-env'],
          },
        },
      },
    ],
  },
  optimization: {
    minimize: true,
  },
};
