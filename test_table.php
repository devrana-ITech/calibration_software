<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Calibration Table</title>

    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php
                    $numberOfSamplingForEachMachine = 3;
                ?>

                <form action="#" method="post" class="form mt-3">
                   <?php //@csrf ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    Step
                                </th>
                                <th colspan="<?php echo $numberOfSamplingForEachMachine ?>" class="text-center">
                                    Calibration For
                                </th>
                                <th colspan="<?php echo $numberOfSamplingForEachMachine ?>" class="text-center">
                                    Calibration By
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            for ($i = 1; $i <= $repeatation; $i++){ ?>
                                <tr>
                                    <td>
                                        <input class="form-control" type="text"
                                            name="data[{{ $i }}][step]" placeholder="step/degree">
                                    </td>
                                    <?php for ($samplingForNo = 1; $samplingForNo <= $numberOfSamplingForEachMachine; $samplingForNo++) { ?>
                                        <td>
                                            <input class="form-control" type="number"
                                                name="data[<?php $i ?>][calibration_for][<?php echo $samplingForNo ?>]"
                                                placeholder="Sample No. <?php echo $samplingForNo ?>">
                                        </td>
                                    <?php } ?>
                                    <?php for ($samplingByNo = 1; $samplingByNo <= $numberOfSamplingForEachMachine; $samplingByNo++) { ?>
                                        <td>
                                            <input class="form-control" type="number"
                                                name="data[{{ $i }}][calibration_by][<?php echo $samplingByNo ?>]"
                                                placeholder="Sample No. <?php echo $samplingByNo ?>">
                                        </td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-success">
                                Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>