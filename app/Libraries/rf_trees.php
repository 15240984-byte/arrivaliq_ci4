<?php
// Generated 100 Decision Trees for Random Forest ArrivalIQ
return array (
  0 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 10,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 12,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 24,
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
    ),
  ),
  1 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 13,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  2 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 11,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 9,
              '3-5 kali' => 1,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 18,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  3 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
        ),
      ),
    ),
  ),
  4 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 22,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                  'tidak pernah' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 9,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '1-2 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 14,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  5 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 9,
                  '3-5 kali' => 5,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 1,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 11,
                  '1-2 kali' => 5,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 5,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 7,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  6 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 20,
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 12,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  7 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 3,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 4,
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
    ),
  ),
  8 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
              '3-5 kali' => 5,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 8,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 8,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 8,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 3,
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 10,
              'Lebih dari 5 kali' => 8,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 7,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  9 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
    ),
  ),
  10 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 4,
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
    ),
  ),
  11 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 14,
              'Lebih dari 5 kali' => 9,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 9,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 1,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  12 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                  'tidak pernah' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 11,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'tidak pernah' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 7,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
    ),
  ),
  13 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 4,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 2,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 14,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 8,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 3,
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 5,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
              '3-5 kali' => 3,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 1,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  14 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
              '3-5 kali' => 5,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 12,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 6,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 5,
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
              '3-5 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  15 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
              '3-5 kali' => 3,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 5,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 5,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 5,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  '1-2 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  16 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 4,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 17,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  17 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 14,
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 4,
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  18 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 4,
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 8,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
              '3-5 kali' => 2,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  19 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 11,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 5,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  20 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
              '3-5 kali' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 6,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 16,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  21 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 12,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 9,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
    ),
  ),
  22 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 8,
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 16,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 30,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  23 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 6,
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 3,
                  '1-2 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
              '3-5 kali' => 2,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
              '3-5 kali' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 20,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 4,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  24 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 31,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              '1-2 kali' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 7,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  25 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 11,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  26 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 6,
                  'tidak pernah' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 29,
        ),
      ),
    ),
  ),
  27 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 5,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
              '3-5 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 9,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  28 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 7,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
              '3-5 kali' => 7,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
              'tidak pernah' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 12,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
        ),
      ),
    ),
  ),
  29 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 7,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 9,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 9,
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 2,
                  'tidak pernah' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  30 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 12,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 35,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  31 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 15,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  'tidak pernah' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 22,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 7,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  32 => 
  array (
    'type' => 'node',
    'feature' => 'jarak',
    'default' => '3-5 kali',
    'branches' => 
    array (
      '>15km' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 1,
              '1-2 kali' => 1,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      '<2 km' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 12,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 7,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 5,
            ),
          ),
        ),
      ),
      '2-5km' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'tidak pernah' => 2,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      '5-10 km' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  33 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 8,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 10,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 11,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                  'tidak pernah' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  34 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
            ),
          ),
        ),
      ),
    ),
  ),
  35 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 12,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 12,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
    ),
  ),
  36 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 11,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  37 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
              '3-5 kali' => 2,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 8,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 15,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  38 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 12,
              '3-5 kali' => 4,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 2,
                  'tidak pernah' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 31,
        ),
      ),
    ),
  ),
  39 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 12,
                  '1-2 kali' => 4,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 12,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 1,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 5,
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  40 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 12,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 14,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
        ),
      ),
    ),
  ),
  41 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 12,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
              '1-2 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 19,
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
              '3-5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  42 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 36,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 17,
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  43 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 12,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  44 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 30,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  45 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  46 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 9,
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
              '3-5 kali' => 3,
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  47 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 18,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 11,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 5,
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
              '3-5 kali' => 2,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  48 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 34,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  49 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 14,
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 5,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
        ),
      ),
    ),
  ),
  50 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
    ),
  ),
  51 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 8,
              '3-5 kali' => 2,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 4,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  52 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
              '3-5 kali' => 9,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 9,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 14,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
        ),
      ),
    ),
  ),
  53 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '1-2 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
              '3-5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 13,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'tidak pernah' => 2,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
    ),
  ),
  54 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 11,
                  '3-5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 8,
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  55 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  56 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '1-2 kali' => 5,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
              '3-5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 22,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 13,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  57 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 6,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 8,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 11,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 1,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
    ),
  ),
  58 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 33,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 12,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 6,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  59 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 5,
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 11,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  60 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 9,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 11,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 11,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
        ),
      ),
    ),
  ),
  61 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
    ),
  ),
  62 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 4,
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 1,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 10,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 10,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 11,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  63 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
              '3-5 kali' => 8,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 29,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 17,
              '3-5 kali' => 3,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  64 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 4,
              '1-2 kali' => 2,
              '3-5 kali' => 1,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 8,
              '3-5 kali' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
    ),
  ),
  65 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
              '3-5 kali' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 4,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 18,
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 25,
        ),
      ),
    ),
  ),
  66 => 
  array (
    'type' => 'node',
    'feature' => 'jarak',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      '<2 km' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'tidak pernah' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 16,
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 5,
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      '2-5km' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                  'tidak pernah' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 6,
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
        ),
      ),
      '>15km' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
              '1-2 kali' => 1,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      '5-10 km' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              '1-2 kali' => 1,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  67 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 9,
                  '3-5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
              '3-5 kali' => 2,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 37,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 9,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              '3-5 kali' => 1,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  68 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 5,
              '1-2 kali' => 5,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 10,
              '3-5 kali' => 2,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  69 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
              'tidak pernah' => 3,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 3,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 31,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  70 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 6,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
              '3-5 kali' => 2,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  71 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 12,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 36,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 21,
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 6,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  72 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 5,
                  '1-2 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 7,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 8,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 6,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  73 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 5,
              '3-5 kali' => 2,
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 23,
        ),
      ),
    ),
  ),
  74 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 9,
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 12,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
    ),
  ),
  75 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 23,
        ),
      ),
    ),
  ),
  76 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 34,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  77 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 23,
              'Lebih dari 5 kali' => 6,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 5,
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 22,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 8,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
        ),
      ),
    ),
  ),
  78 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 9,
                  '3-5 kali' => 5,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 22,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 10,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  79 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
              '1-2 kali' => 3,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 9,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 9,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 7,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  80 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 4,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
              '3-5 kali' => 1,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 6,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 13,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 8,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 9,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  81 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 2,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 8,
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 12,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 6,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  82 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 19,
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 11,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 23,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 13,
            ),
          ),
        ),
      ),
    ),
  ),
  83 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  '1-2 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 28,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Mobil' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  84 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 30,
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  85 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 15,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 39,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  86 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
              '3-5 kali' => 7,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 3,
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                  '3-5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 13,
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 10,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 6,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  87 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 6,
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 10,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 6,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 9,
                  '3-5 kali' => 6,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 3,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  88 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 4,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 12,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 10,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 2,
              'Lebih dari 5 kali' => 1,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 5,
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 27,
        ),
      ),
    ),
  ),
  89 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 9,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 4,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 24,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 12,
              '3-5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  90 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 15,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 11,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 14,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 8,
            ),
          ),
        ),
      ),
    ),
  ),
  91 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 6,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 8,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
              '1-2 kali' => 1,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 8,
              'Lebih dari 5 kali' => 6,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 26,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 8,
                  '3-5 kali' => 6,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  92 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              'jalan kaki' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 32,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 4,
                  '1-2 kali' => 2,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 4,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  93 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'tidak pernah' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 5,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 38,
        ),
      ),
    ),
  ),
  94 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  '1-2 kali' => 3,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 5,
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 4,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 7,
              '3-5 kali' => 7,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 13,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 6,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 15,
            ),
          ),
        ),
      ),
    ),
  ),
  95 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
              '3-5 kali' => 1,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                  '3-5 kali' => 4,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 2,
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 31,
        ),
      ),
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 10,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 9,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 4,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 4,
            ),
          ),
        ),
      ),
    ),
  ),
  96 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'tidak pernah',
    'branches' => 
    array (
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 1,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 7,
                  '3-5 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 2,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 7,
                  '3-5 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 4,
              'Lebih dari 5 kali' => 3,
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 9,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 12,
                  '1-2 kali' => 3,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 12,
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  97 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 3,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 3,
                ),
              ),
              'Busway' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'transportasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'Mobil' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              'Motor' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 4,
                  '3-5 kali' => 3,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          'Mobil' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          'Busway' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 3,
              '3-5 kali' => 3,
            ),
          ),
          'jalan kaki' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 1,
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 31,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'transportasi',
        'default' => '1-2 kali',
        'branches' => 
        array (
          'Busway' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 6,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
            ),
          ),
          'Motor' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
  98 => 
  array (
    'type' => 'node',
    'feature' => 'transportasi',
    'default' => 'Lebih dari 5 kali',
    'branches' => 
    array (
      'Busway' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
              '3-5 kali' => 1,
            ),
          ),
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '1-2 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 5,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 1,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'jalan kaki' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'tidak pernah',
        'branches' => 
        array (
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 9,
                  '1-2 kali' => 2,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 10,
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 3,
            ),
          ),
        ),
      ),
      'Motor' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 3,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 5,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 2,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                  'Lebih dari 5 kali' => 4,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'tidak pernah',
            'branches' => 
            array (
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                  'Lebih dari 5 kali' => 2,
                  'tidak pernah' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  '3-5 kali' => 1,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'Mobil' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '1-2 kali' => 2,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 2,
                ),
              ),
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => '3-5 kali',
            'distribution' => 
            array (
              '3-5 kali' => 3,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 4,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  99 => 
  array (
    'type' => 'node',
    'feature' => 'kemacetan',
    'default' => '3-5 kali',
    'branches' => 
    array (
      'sering' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '3-5 kali',
        'branches' => 
        array (
          '>15km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 8,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 1,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 4,
                  'tidak pernah' => 1,
                ),
              ),
            ),
          ),
          '5-10 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '3-5 kali',
            'branches' => 
            array (
              'lebih dari 1 jam' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 7,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 6,
                  '1-2 kali' => 2,
                ),
              ),
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 5,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 2,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 1,
                  'Lebih dari 5 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
        ),
      ),
      'tidak pernah' => 
      array (
        'type' => 'leaf',
        'prediction' => 'tidak pernah',
        'distribution' => 
        array (
          'tidak pernah' => 21,
        ),
      ),
      'jarang' => 
      array (
        'type' => 'node',
        'feature' => 'jarak',
        'default' => '1-2 kali',
        'branches' => 
        array (
          '5-10 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 12,
            ),
          ),
          '2-5km' => 
          array (
            'type' => 'node',
            'feature' => 'durasi',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '30-45 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '3-5 kali',
                'distribution' => 
                array (
                  '3-5 kali' => 2,
                  '1-2 kali' => 1,
                ),
              ),
              '15-30 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 10,
                ),
              ),
              '<15 mnt' => 
              array (
                'type' => 'leaf',
                'prediction' => 'tidak pernah',
                'distribution' => 
                array (
                  'tidak pernah' => 2,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '<2 km' => 
          array (
            'type' => 'leaf',
            'prediction' => '1-2 kali',
            'distribution' => 
            array (
              '1-2 kali' => 3,
            ),
          ),
          '>15km' => 
          array (
            'type' => 'leaf',
            'prediction' => 'tidak pernah',
            'distribution' => 
            array (
              'tidak pernah' => 1,
            ),
          ),
        ),
      ),
      'sangat sering' => 
      array (
        'type' => 'node',
        'feature' => 'durasi',
        'default' => 'Lebih dari 5 kali',
        'branches' => 
        array (
          'lebih dari 1 jam' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '>15km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 11,
                ),
              ),
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 3,
                  '3-5 kali' => 1,
                ),
              ),
            ),
          ),
          '30-45 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => '1-2 kali',
            'branches' => 
            array (
              '5-10 km' => 
              array (
                'type' => 'leaf',
                'prediction' => '1-2 kali',
                'distribution' => 
                array (
                  '1-2 kali' => 4,
                  'Lebih dari 5 kali' => 2,
                ),
              ),
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 1,
                ),
              ),
            ),
          ),
          '15-30 mnt' => 
          array (
            'type' => 'node',
            'feature' => 'jarak',
            'default' => 'Lebih dari 5 kali',
            'branches' => 
            array (
              '2-5km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                  '3-5 kali' => 1,
                ),
              ),
              '<2 km' => 
              array (
                'type' => 'leaf',
                'prediction' => 'Lebih dari 5 kali',
                'distribution' => 
                array (
                  'Lebih dari 5 kali' => 2,
                ),
              ),
            ),
          ),
          '<15 mnt' => 
          array (
            'type' => 'leaf',
            'prediction' => 'Lebih dari 5 kali',
            'distribution' => 
            array (
              'Lebih dari 5 kali' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
);
