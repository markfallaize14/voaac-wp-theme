const sass = require('node-sass');

module.exports = function(grunt) {

  grunt.initConfig({
    pkg: grunt.file.readJSON('package.json'),

    sass: {
      dist: {
        options: {
          implementation: sass,
          style: 'compressed'
        },
        files: {
          'dist/css/style.min.css': 'assets/sass/main.scss',
          'dist/css/admin.min.css': 'assets/sass/admin.scss',
        }
      }
    },

    autoprefixer: {
      dist: {
        files: {
          'dist/css/style.min.css':'dist/css/style.min.css',
          'dist/css/admin.min.css':'dist/css/admin.min.css',
        },
        options: {
          map: true
        }
      }
    },

    uglify: {
      dist: {
        files: {
          'dist/js/script.min.js': ['node_modules/jquery/dist/jquery.min.js', 'node_modules/@popperjs/core/dist/umd/popper.js','node_modules/bootstrap/dist/js/bootstrap.min.js', 'assets/js/splide.js', 'assets/js/iframeResizer.min.js', 'assets/js/smoothstate.js', 'assets/js/lity.js', 'assets/js/accordion.js', 'assets/js/geolocation.js', 'assets/js/menu-filters.js', 'assets/js/script.js', 'assets/js/tracking.js', 'assets/js/lazy-load.js']
        }
      }
    },

    imagemin: {
      dist: {
        files: [
          {
            expand: true,
            cwd: 'assets/img/',
            src: ['assets/**/*.{png,jpg,gif}'],
            dest: 'assets/img/'
          }
        ]

      }
    },

    watch: {
      sass: {
        files: 'assets/sass/**',
        tasks: ['sass', 'autoprefixer'],
      },

      uglify: {
        files: 'assets/js/**',
        tasks: ['newer:uglify'],
      },

      imagemin: {
        files: 'assets/img/**',
        tasks: ['newer:imagemin'],
      }
    },

    exec: {
      bitbucket_deploy_staging: {
        command: 'echo "Deploying to staging"'
      },
      bitbucket_deploy_live: {
        command: 'echo "Deploying to live"'
      }
    },

    browserSync: {
      dev: {
          bsFiles: {
              src : [
                'dist/**',
                {
                  match: 'dist/**',
                  fn:    function (event, file) {
                    if (event == 'change') {
                      this.reload();
                    }
                  }
                }
              ]
          },

          options: {
              watchTask: true,
              proxy: 'voaac.localhost',
              notify: false,
              ghostMode: false
          }
      }
    }
  });

  grunt.event.on('watch', function(action, filepath, target) {
    grunt.log.writeln(target + ': ' + filepath + ' has ' + action);
  });

  grunt.loadNpmTasks('grunt-contrib-watch');
  grunt.loadNpmTasks('grunt-sass');
  grunt.loadNpmTasks('grunt-contrib-imagemin');
  grunt.loadNpmTasks('grunt-contrib-uglify');
  grunt.loadNpmTasks('grunt-autoprefixer');
  grunt.loadNpmTasks('grunt-newer');
  grunt.loadNpmTasks('grunt-exec');
  grunt.loadNpmTasks('grunt-browser-sync');

  grunt.registerTask('default', ['sass', 'autoprefixer', 'newer:imagemin', 'newer:uglify']);
  grunt.registerTask('develop', ['browserSync', 'watch']);
};