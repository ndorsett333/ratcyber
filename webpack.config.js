const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const TerserPlugin = require('terser-webpack-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');

const isProd = process.env.NODE_ENV === 'production';
const debug = process.env.SCRIPT_DEBUG === 'true' || !isProd;

module.exports = {
  entry: {
    adminCss: './assets/src/scss/main.scss',
    admin: './assets/src/js/admin.js',
    login: './assets/src/js/login.js'
  },
  output: {
    path: path.resolve(__dirname, 'assets/dist'),
    filename: 'js/[name].min.js',
    clean: true
  },
  module: {
    rules: [
      {
        test: /\.scss$/,
        use: [
          MiniCssExtractPlugin.loader,
          'css-loader',
          {
            loader: 'sass-loader',
            options: {
              api: 'modern',
              sassOptions: {
                outputStyle: debug ? 'expanded' : 'compressed'
              }
            }
          }
        ]
      }
    ]
  },
  optimization: {
    minimizer: [
      new TerserPlugin({
        terserOptions: {
          compress: { drop_console: !debug }
        }
      }),
      new CssMinimizerPlugin()
    ]
  },
  plugins: [
    new MiniCssExtractPlugin({
      filename: 'css/admin.min.css'
    })
  ],
  resolve: {
    alias: {
      '@scss': path.resolve(__dirname, 'assets/src/scss/'),
      '@js': path.resolve(__dirname, 'assets/src/js/')
    }
  }
};
