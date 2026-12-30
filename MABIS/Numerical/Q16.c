#include <stdio.h>
#include <math.h>

int main() {
    int i, j, k, n, max;
    float a[10][10], b[10], x[10], xnew[10];
    float sum, error, tol;

    printf("Enter the number of equations:\n");
    scanf("%d", &n);

    printf("Enter the coefficients matrix:\n");
    for (i = 0; i < n; i++) {
        for (j = 0; j < n; j++) {
            scanf("%f", &a[i][j]);
        }
    }

    printf("Enter the constant matrix:\n");
    for (i = 0; i < n; i++) {
        scanf("%f", &b[i]);
    }

    printf("Enter initial values:\n");
    for (i = 0; i < n; i++) {
        scanf("%f", &x[i]);
    }

    printf("Enter tolerance:\n");
    scanf("%f", &tol);

    printf("Enter maximum number of iterations:\n");
    scanf("%d", &max);

    for (k = 1; k <= max; k++) {

        /* Calculate new values */
        for (i = 0; i < n; i++) {
            sum = b[i];

            for (j = 0; j < n; j++) {
                if (j != i) {
                    sum = sum - a[i][j] * x[j];
                }
            }

            xnew[i] = sum / a[i][i];
        }

        /* Calculate error */
        error = 0;

        for (i = 0; i < n; i++) {
            if (fabs(xnew[i] - x[i]) > error) {
                error = fabs(xnew[i] - x[i]);
            }
        }

        /* Update old values */
        for (i = 0; i < n; i++) {
            x[i] = xnew[i];
        }

        /* Check convergence */
        if (error < tol) {
            break;
        }
    }

    printf("\nSolution:\n");

    for (i = 0; i < n; i++) {
        printf("x[%d] = %f\n", i, x[i]);
    }

    printf("Number of iterations = %d\n", k);

    return 0;
}
