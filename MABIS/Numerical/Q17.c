	#include <stdio.h>
#include <conio.h>
#include <math.h>

int main()
{
    int n, i, j, k, max;
    // Fixed: Properly declared as arrays to store matrix coefficients and values
    float a[10][10], b[10], x[10]; 
    float old, sum, error, tol;

    printf("Enter the number of equations: ");
    scanf("%d", &n);

    printf("Enter the coefficient matrix:\n");
    for (i = 0; i < n; i++)
    {
        for (j = 0; j < n; j++)
        {
            scanf("%f", &a[i][j]);
        }
    }

    printf("Enter the constant matrix:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%f", &b[i]);
    }

    printf("Enter initial values:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%f", &x[i]);
    }

    printf("Enter tolerance: ");
    scanf("%f", &tol);

    printf("Enter maximum number of iterations: ");
    scanf("%d", &max);

    // Gauss-Seidel Iteration Loop
    for (k = 1; k <= max; k++)
    {
        error = 0;
        for (i = 0; i < n; i++)
        {
            old = x[i];
            sum = b[i];
            
            for (j = 0; j < n; j++)
            {
                if (j != i)
                {
                    // Uses the most recently updated x[j] values immediately
                    sum = sum - a[i][j] * x[j];
                }
            }
            
            // In-place update makes this Gauss-Seidel (not Jacobi)
            x[i] = sum / a[i][i]; 
            
            // Track the maximum error in the current iteration
            if (fabs(x[i] - old) > error)
            {
                error = fabs(x[i] - old);
            }
        }
        
        // Stop early if convergence condition is met
        if (error < tol)
        {
            break;
        }
    }

    // Output results
    printf("\nSolution:\n");
    for (i = 0; i < n; i++)
    {
        printf("x%d = %f\n", i + 1, x[i]);
    }

    printf("Number of iterations = %d\n", (k > max) ? max : k);

    getch();
    return 0;
}

